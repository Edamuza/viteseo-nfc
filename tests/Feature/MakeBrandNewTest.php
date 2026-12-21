<?php

namespace Tests\Feature;

use App\Enums\NfcMode;
use App\Models\Card;
use App\Models\CardEvent;
use App\Models\User;
use App\Services\CardGenerationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MakeBrandNewTest extends TestCase
{
    use RefreshDatabase;

    private const PIN = '042581';

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function admin(): User
    {
        return User::firstOrCreate(
            ['email' => 'a@example.com'],
            ['name' => 'A', 'password' => Hash::make('correct-horse-1')]
        );
    }

    /** A printed card a customer has fully set up, visited and signed in to. */
    private function usedCard(): Card
    {
        $cards = app(CardGenerationService::class);
        $card = $cards->generate(1)->first();
        $cards->personalizePin($card, self::PIN);

        Storage::disk('public')->put('profile-avatars/old.jpg', 'x');
        $card->nfcLinks()->create(['title' => 'Site', 'url' => 'https://example.com', 'sort_order' => 0, 'is_active' => true]);
        $profile = $card->profile()->make(['display_name' => 'Prevhold Sentinel']);
        $profile->avatar_path = 'profile-avatars/old.jpg';
        $card->profile()->save($profile);
        $card->forceFill([
            'nfc_mode' => 'profile', 'nfc_configured_at' => now(), 'card_name' => 'Old name',
            'qr_destination' => 'https://example.com/qr', 'qr_configured_at' => now(),
            'last_owner_activity_at' => now(),
        ])->save();
        DB::table('card_events')->insert(['card_id' => $card->id, 'type' => CardEvent::VIEW, 'visitor' => 'v', 'created_at' => now()]);

        return $card->fresh();
    }

    public function test_a_printed_card_returns_to_factory_state_but_keeps_its_identity(): void
    {
        $card = $this->usedCard();
        [$number, $publicId] = [$card->card_number, $card->public_id];

        $this->actingAs($this->admin())
            ->post(route('admin.cards.brand-new', $card->public_id))
            ->assertRedirect(route('admin.cards.show', $publicId))
            ->assertSessionHas('status');

        $card->refresh();
        $this->assertSame([$number, $publicId], [$card->card_number, $card->public_id]);
        $this->assertSame(0, $card->nfcLinks()->count());
        $this->assertNull($card->profile);
        $this->assertSame(NfcMode::Links, $card->nfcMode());
        $this->assertNull($card->nfc_configured_at);
        $this->assertNull($card->qr_destination);
        $this->assertNull($card->card_name);
        $this->assertNull($card->last_owner_activity_at);
        $this->assertFalse($card->pinIsPersonalized());
        $cards = app(CardGenerationService::class);
        $this->assertTrue($cards->verifyPin($card, CardGenerationService::UNIVERSAL_PIN));
        $this->assertFalse($cards->verifyPin($card, self::PIN));
        $this->assertSame(0, CardEvent::query()->where('card_id', $card->id)->count());
        Storage::disk('public')->assertMissing('profile-avatars/old.jpg');

        // It no longer counts as a user.
        $users = collect($this->get('/admin/users')->assertOk()->viewData('users')->items());
        $this->assertFalse($users->contains('id', $card->id));
        // The next tap starts setup from scratch.
        $this->get('/n/'.$publicId)->assertOk()->assertDontSee('Prevhold Sentinel');
    }

    public function test_the_previous_owners_unlocked_phone_is_locked_out(): void
    {
        $card = $this->usedCard();

        // The old owner unlocks their manage page...
        $this->post('/n/'.$card->public_id.'/manage/unlock', ['activation_pin' => self::PIN])->assertRedirect();
        $this->get('/n/'.$card->public_id.'/manage')->assertOk()->assertSee('<h2>Change PIN</h2>', false);

        $this->get(route('nfc.profile.edit', $card))->assertViewHas('unlocked', true);

        app(\App\Services\CardResetService::class)->makeBrandNew($card);

        // ...and the same session is locked out once the card is brand new.
        $this->get('/n/'.$card->public_id.'/manage')->assertDontSee('<h2>Change PIN</h2>', false);
        $this->get(route('nfc.profile.edit', $card))->assertViewHas('unlocked', false);
    }

    public function test_changing_the_pin_keeps_this_phone_unlocked_but_locks_others(): void
    {
        $card = $this->usedCard();
        $this->post('/n/'.$card->public_id.'/manage/unlock', ['activation_pin' => self::PIN]);
        $other = app(\App\Services\CardOwnerGate::class)->sessionEntry($card);

        $this->post(route('nfc.manage.pin', $card), ['new_pin' => '135792', 'new_pin_confirmation' => '135792'])
            ->assertSessionHas('status', 'Your card PIN has been changed.');
        $this->get(route('nfc.manage', $card))->assertOk()->assertSee('<h2>Change PIN</h2>', false);

        // A session unlocked with the old PIN no longer works.
        $this->flushSession();
        $this->withSession($other)->get(route('nfc.manage', $card))->assertDontSee('<h2>Change PIN</h2>', false);
    }

    public function test_an_owner_added_card_is_deleted(): void
    {
        $this->post('/add-card', ['new_pin' => self::PIN, 'new_pin_confirmation' => self::PIN]);
        $card = Card::query()->where('source', 'own')->sole();

        $this->actingAs($this->admin())
            ->post(route('admin.cards.brand-new', $card->public_id))
            ->assertRedirect(route('admin.dashboard'));

        $this->assertNull(Card::query()->find($card->id));
    }

    public function test_bulk_needs_the_typed_confirmation_and_handles_both_kinds(): void
    {
        $a = $this->usedCard();
        $b = $this->usedCard();
        $untouched = $this->usedCard();
        $this->post('/add-card', ['new_pin' => self::PIN, 'new_pin_confirmation' => self::PIN]);
        $own = Card::query()->where('source', 'own')->sole();
        $this->actingAs($this->admin());

        $this->post(route('admin.cards.brand-new.bulk'), ['cards' => [$a->public_id], 'confirm' => 'reset'])
            ->assertSessionHasErrors('confirm');
        $this->assertTrue($a->fresh()->pinIsPersonalized());

        $this->post(route('admin.cards.brand-new.bulk'), [
            'cards' => [$a->public_id, $b->public_id, $own->public_id, 'NOSUCHCARD'], 'confirm' => 'RESET',
        ])->assertRedirect(route('admin.dashboard'))
          ->assertSessionHas('status', '2 cards made brand new, 1 owner-added card deleted.');

        $this->assertFalse($a->fresh()->pinIsPersonalized());
        $this->assertFalse($b->fresh()->pinIsPersonalized());
        $this->assertNull(Card::query()->find($own->id));
        $this->assertTrue($untouched->fresh()->pinIsPersonalized());
        $this->assertSame('Prevhold Sentinel', $untouched->fresh()->profile->display_name);
    }

    public function test_bulk_is_capped_and_admin_only(): void
    {
        $this->post(route('admin.cards.brand-new.bulk'), ['cards' => ['X'], 'confirm' => 'RESET'])
            ->assertRedirect('/admin/login');
        $card = $this->usedCard();
        $this->post(route('admin.cards.brand-new', $card->public_id))->assertRedirect('/admin/login');
        $this->assertTrue($card->fresh()->pinIsPersonalized());

        $this->actingAs($this->admin())
            ->post(route('admin.cards.brand-new.bulk'), ['cards' => array_fill(0, 101, 'X'), 'confirm' => 'RESET'])
            ->assertSessionHasErrors('cards');
    }

    public function test_the_buttons_are_on_the_pages(): void
    {
        $card = $this->usedCard();
        $this->actingAs($this->admin());

        $this->get('/admin')->assertOk()
            ->assertSee(route('admin.cards.brand-new.bulk'))
            ->assertSee('value="'.$card->public_id.'" form="bulk-reset"', false);
        $this->get(route('admin.cards.show', [$card->public_id, 'edit' => 1]))
            ->assertSee(route('admin.cards.brand-new', $card->public_id));
    }
}
