<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\CardEvent;
use App\Models\User;
use App\Services\CardGenerationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUsersTest extends TestCase
{
    use RefreshDatabase;

    private const PIN = '042581';

    private function admin(): User
    {
        return User::firstOrCreate(
            ['email' => 'a@example.com'],
            ['name' => 'A', 'password' => Hash::make('correct-horse-1')]
        );
    }

    private function claimed(string $at, ?string $signedIn = null): Card
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        DB::table('cards')->where('id', $card->id)->update([
            'pin_personalized_at' => $at,
            'last_owner_activity_at' => $signedIn,
        ]);

        return $card->refresh();
    }

    private function event(Card $card, string $at, string $type = CardEvent::VIEW, string $visitor = 'v1'): void
    {
        DB::table('card_events')->insert([
            'card_id' => $card->id, 'type' => $type, 'device' => 'android',
            'visitor' => $visitor, 'created_at' => $at,
        ]);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin/users')->assertRedirect('/admin/login');
    }

    public function test_unclaimed_cards_are_not_users(): void
    {
        app(CardGenerationService::class)->generate(3);

        $this->actingAs($this->admin())->get('/admin/users')->assertOk()
            ->assertSee('No one has set up a card yet.')
            ->assertSee('0 of 3');
    }

    public function test_activity_counts_owner_sign_in_and_visitors(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 21)->setTime(12, 0));

        $signedIn = $this->claimed('2026-10-01 00:00:00', '2026-12-20 10:00:00');
        $visited = $this->claimed('2026-10-01 00:00:00');
        $this->event($visited, '2026-12-01 10:00:00');
        $this->event($visited, '2026-12-01 11:00:00', CardEvent::VIEW, 'v2');
        $this->event($visited, '2026-12-02 11:00:00', CardEvent::CLICK);
        $quiet = $this->claimed('2026-10-01 00:00:00', '2026-09-01 00:00:00');
        $this->event($quiet, '2026-10-02 00:00:00');
        $new = $this->claimed('2026-12-19 00:00:00', '2026-12-19 00:00:00');

        $page = $this->actingAs($this->admin())->get('/admin/users')->assertOk();
        $summary = $page->viewData('summary');

        $this->assertSame(4, $summary['users']);
        $this->assertSame(2, $summary['active7']);
        $this->assertSame(3, $summary['active30']);
        $this->assertSame(2, $summary['signedIn7']);
        $this->assertSame(1, $summary['new7']);
        $this->assertSame(2, $summary['views30']);
        $this->assertSame(1, $summary['clicks30']);
        $this->assertSame(2, $page->viewData('trend')['visitors']);

        $ids = fn ($filter) => collect($this->get('/admin/users?filter='.$filter)->viewData('users')->items())
            ->pluck('id')->sort()->values()->all();
        $this->assertSame(collect([$signedIn->id, $visited->id, $new->id])->sort()->values()->all(), $ids('active'));
        $this->assertSame([$quiet->id], $ids('inactive'));

        // Recent activity first, whether it came from the owner or a visitor.
        $order = collect($this->get('/admin/users')->viewData('users')->items())->pluck('id')->all();
        $this->assertSame([$signedIn->id, $new->id, $visited->id, $quiet->id], $order);
    }

    public function test_days_are_bucketed_in_the_insights_timezone(): void
    {
        config(['nfc.insights_timezone' => 'Asia/Manila']);
        $this->travelTo(now()->setDate(2026, 12, 21)->setTime(12, 0));

        // 17:00 UTC on the 19th is 01:00 on the 20th in Manila.
        $card = $this->claimed('2026-12-19 17:00:00');
        $this->event($card, '2026-12-19 17:00:00');

        $days = $this->actingAs($this->admin())->get('/admin/users')->viewData('trend')['days'];
        $this->assertSame(['new' => 1, 'active' => 1, 'views' => 1], $days['2026-12-20']);
        $this->assertSame(['new' => 0, 'active' => 0, 'views' => 0], $days['2026-12-19']);
    }

    public function test_unlocking_a_card_records_the_owner_sign_in_without_touching_updated_at(): void
    {
        $this->post('/add-card', ['new_pin' => self::PIN, 'new_pin_confirmation' => self::PIN])->assertRedirect();
        $card = Card::query()->where('source', 'own')->sole();
        $this->assertNotNull($card->last_owner_activity_at);

        DB::table('cards')->where('id', $card->id)->update([
            'last_owner_activity_at' => null, 'updated_at' => '2026-01-01 00:00:00',
        ]);
        $this->flushSession();

        $this->post('/n/'.$card->public_id.'/manage/unlock', ['activation_pin' => self::PIN])->assertRedirect();

        $card->refresh();
        $this->assertNotNull($card->last_owner_activity_at);
        $this->assertSame('2026-01-01 00:00:00', $card->updated_at->format('Y-m-d H:i:s'));

        $this->actingAs($this->admin())->get('/admin/users')->assertOk()
            ->assertSee($card->card_number)->assertSee('Own card')->assertSee('Active this week');
    }

    public function test_the_list_keeps_a_constant_query_count(): void
    {
        foreach (range(1, 3) as $i) {
            $this->event($this->claimed(now()->toDateTimeString()), now()->toDateTimeString());
        }
        $this->actingAs($this->admin());

        DB::enableQueryLog();
        $this->get('/admin/users')->assertOk();
        $few = count(DB::getQueryLog());

        foreach (range(1, 10) as $i) {
            $this->event($this->claimed(now()->toDateTimeString()), now()->toDateTimeString());
        }
        DB::flushQueryLog();
        $this->get('/admin/users')->assertOk();

        $this->assertSame($few, count(DB::getQueryLog()));
    }

    public function test_the_sidebar_links_to_users(): void
    {
        $this->actingAs($this->admin())->get('/admin')->assertOk()
            ->assertSee(route('admin.users'));
    }
}
