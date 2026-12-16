<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\CardEvent;
use App\Services\CardGenerationService;
use App\Services\CardInsights;
use App\Services\CardInsightsReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Insights: what gets counted, what never does, and that only the card's
 * owner can read the numbers.
 */
class CardInsightsTest extends TestCase
{
    use RefreshDatabase;

    private const PHONE = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148';

    private function profileCard(): Card
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        $card->forceFill(['nfc_mode' => 'profile'])->save();
        $card->profile()->save($card->profile()->make([
            'display_name' => 'Uriel Papa',
            'email'        => 'hi@example.com',
            'cta_label'    => 'Book a call',
            'cta_url'      => 'https://example.com/book',
        ]));
        $card->nfcLinks()->create(['title' => 'Website', 'url' => 'https://example.com', 'sort_order' => 1, 'is_active' => true]);

        return $card->fresh();
    }

    private function unlock(Card $card): void
    {
        $this->post('/n/'.$card->public_id.'/manage/unlock', [
            'activation_pin'        => '000000',
            'new_pin'               => '222222',
            'new_pin_confirmation'  => '222222',
        ]);
    }

    public function test_a_visit_from_a_phone_is_recorded_without_storing_who_it_was(): void
    {
        $card = $this->profileCard();

        $this->withHeaders(['User-Agent' => self::PHONE, 'CF-IPCountry' => 'PH'])
            ->get('/n/'.$card->public_id)->assertOk();

        $event = CardEvent::sole();
        $this->assertSame(CardEvent::VIEW, $event->type);
        $this->assertSame('tap', $event->source);
        $this->assertSame('ios', $event->device);
        $this->assertSame('PH', $event->country);
        $this->assertSame(16, strlen($event->visitor));
        $this->assertStringNotContainsString('127.0.0.1', json_encode($event->getAttributes()));
    }

    public function test_link_preview_robots_and_head_requests_are_not_counted(): void
    {
        $card = $this->profileCard();

        foreach (['WhatsApp/2.23.20.0', 'facebookexternalhit/1.1', 'Slackbot-LinkExpanding 1.0', 'TelegramBot (like TwitterBot)', 'curl/8.4.0', ''] as $agent) {
            $this->withHeaders(['User-Agent' => $agent])->get('/n/'.$card->public_id)->assertOk();
        }
        $this->withHeaders(['User-Agent' => self::PHONE])->head('/n/'.$card->public_id);

        $this->assertSame(0, CardEvent::count());
    }

    public function test_people_inside_social_apps_still_count(): void
    {
        $insights = app(CardInsights::class);

        foreach ([
            'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) Mobile/15E148 [LinkedInApp]',
            'Mozilla/5.0 (Linux; Android 14; CUBOT X30) Chrome/120 Mobile Safari/537.36',
            'Mozilla/5.0 (iPhone) Mobile/15E148 Instagram 300.0',
        ] as $agent) {
            $request = \Illuminate\Http\Request::create('/', 'GET', server: ['HTTP_USER_AGENT' => $agent]);
            $this->assertTrue($insights->isAPerson($request), $agent);
        }
    }

    public function test_the_owners_own_visits_are_not_counted(): void
    {
        $card = $this->profileCard();
        $this->unlock($card);

        $this->withHeaders(['User-Agent' => self::PHONE])->get('/n/'.$card->public_id)->assertOk();

        $this->assertSame(0, CardEvent::count());
    }

    public function test_a_card_that_is_not_set_up_yet_records_nothing(): void
    {
        $card = app(CardGenerationService::class)->generate(1)->first();

        $this->withHeaders(['User-Agent' => self::PHONE])->get('/n/'.$card->public_id);

        $this->assertSame(0, CardEvent::count());
    }

    public function test_a_qr_scan_is_counted_and_marks_the_page_view_that_follows(): void
    {
        $card = $this->profileCard();
        $card->forceFill(['qr_destination' => $card->nfcUrl(), 'qr_configured_at' => now()])->save();

        $this->withHeaders(['User-Agent' => self::PHONE])->get('/q/'.$card->public_id)
            ->assertRedirect($card->nfcUrl());
        $this->withHeaders(['User-Agent' => self::PHONE])->get('/n/'.$card->public_id)->assertOk();

        $this->assertSame(1, CardEvent::where('type', CardEvent::QR_SCAN)->count());
        $this->assertSame('qr', CardEvent::where('type', CardEvent::VIEW)->sole()->source);
    }

    public function test_a_qr_to_an_outside_site_does_not_mark_later_taps_as_scans(): void
    {
        $card = $this->profileCard();
        $card->forceFill(['qr_destination' => 'https://example.com/menu', 'qr_configured_at' => now()])->save();

        $this->withHeaders(['User-Agent' => self::PHONE])->get('/q/'.$card->public_id);
        $this->withHeaders(['User-Agent' => self::PHONE])->get('/n/'.$card->public_id)->assertOk();

        $this->assertSame('tap', CardEvent::where('type', CardEvent::VIEW)->sole()->source);
    }

    public function test_a_wallet_scan_is_attributed_to_wallet(): void
    {
        $card = $this->profileCard();

        $this->withHeaders(['User-Agent' => self::PHONE])->get('/n/'.$card->public_id.'?via=wallet')->assertOk();

        $this->assertSame('wallet', CardEvent::sole()->source);
    }

    public function test_click_beacons_record_the_cards_own_label_never_the_posted_one(): void
    {
        $card = $this->profileCard();
        $link = $card->nfcLinks()->first();

        $this->withHeaders(['User-Agent' => self::PHONE])
            ->post('/n/'.$card->public_id.'/t', ['k' => 'link', 'id' => $link->id, 'label' => 'Injected'])
            ->assertNoContent();
        $this->withHeaders(['User-Agent' => self::PHONE])
            ->post('/n/'.$card->public_id.'/t', ['k' => 'cta'])->assertNoContent();

        $clicks = CardEvent::where('type', CardEvent::CLICK)->orderBy('id')->get();
        $this->assertSame(['Website', 'Book a call'], $clicks->pluck('target_label')->all());
        $this->assertSame('https://example.com', $clicks[0]->target_url);
    }

    public function test_beacons_for_another_cards_link_or_unknown_kinds_record_nothing(): void
    {
        $card = $this->profileCard();
        $other = $this->profileCard();

        $this->withHeaders(['User-Agent' => self::PHONE])
            ->post('/n/'.$card->public_id.'/t', ['k' => 'link', 'id' => $other->nfcLinks()->first()->id])->assertNoContent();
        $this->withHeaders(['User-Agent' => self::PHONE])
            ->post('/n/'.$card->public_id.'/t', ['k' => 'anything'])->assertNoContent();

        $this->assertSame(0, CardEvent::count());
    }

    public function test_the_card_page_carries_the_click_tags_and_beacon(): void
    {
        $card = $this->profileCard();

        $this->get('/n/'.$card->public_id)
            ->assertSee('data-t="link"', false)
            ->assertSee('data-t="cta"', false)
            ->assertSee(str_replace('/', '\\/', route('nfc.track', $card->public_id)), false);
    }

    public function test_saving_the_contact_is_counted(): void
    {
        $card = $this->profileCard();

        $this->withHeaders(['User-Agent' => self::PHONE])->get('/n/'.$card->public_id.'/profile.vcf')->assertOk();

        $this->assertSame(CardEvent::CONTACT_SAVE, CardEvent::sole()->type);
    }

    public function test_a_single_link_card_counts_the_view_and_the_redirect_as_a_click(): void
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        $card->forceFill(['nfc_mode' => 'links'])->save();
        $card->nfcLinks()->create(['title' => 'Shop', 'url' => 'https://shop.example.com', 'sort_order' => 1, 'is_active' => true]);

        $this->withHeaders(['User-Agent' => self::PHONE])->get('/n/'.$card->public_id)
            ->assertRedirect('https://shop.example.com');

        $this->assertSame([CardEvent::VIEW, CardEvent::CLICK], CardEvent::orderBy('id')->pluck('type')->all());
    }

    public function test_insights_needs_the_pin_and_returns_to_insights_after_unlocking(): void
    {
        $card = $this->profileCard();

        $this->get('/n/'.$card->public_id.'/insights')->assertRedirect(route('nfc.manage', $card->public_id));

        $this->post('/n/'.$card->public_id.'/manage/unlock', [
            'activation_pin'       => '000000',
            'new_pin'              => '222222',
            'new_pin_confirmation' => '222222',
        ])->assertRedirect(route('nfc.insights', $card->public_id));

        $this->get('/n/'.$card->public_id.'/insights')
            ->assertOk()
            ->assertViewIs('public.nfc-insights')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_unlocking_one_card_does_not_open_another_cards_insights(): void
    {
        $mine = $this->profileCard();
        $theirs = $this->profileCard();
        $this->unlock($mine);

        $this->get('/n/'.$theirs->public_id.'/insights')->assertRedirect(route('nfc.manage', $theirs->public_id));
    }

    public function test_the_dashboard_shows_the_numbers(): void
    {
        $card = $this->profileCard();
        foreach (range(1, 3) as $i) {
            $this->withHeaders(['User-Agent' => self::PHONE, 'CF-IPCountry' => 'PH'])->get('/n/'.$card->public_id);
        }
        $this->withHeaders(['User-Agent' => self::PHONE])
            ->post('/n/'.$card->public_id.'/t', ['k' => 'link', 'id' => $card->nfcLinks()->first()->id]);

        $this->unlock($card);

        $this->get('/n/'.$card->public_id.'/insights?range=7')
            ->assertOk()
            ->assertSee('Views per day')
            ->assertSee('Website')
            ->assertSee('Philippines')
            ->assertSee('iPhone &amp; iPad', false);
    }

    public function test_the_report_groups_by_manila_days_and_compares_periods(): void
    {
        Carbon::setTestNow('2026-12-16 12:00:00');
        $card = $this->profileCard();
        $make = fn (string $utc, string $type = CardEvent::VIEW, string $visitor = 'a') => CardEvent::forceCreate([
            'card_id' => $card->id, 'type' => $type, 'source' => 'tap', 'device' => 'ios', 'visitor' => $visitor, 'created_at' => $utc,
        ]);

        // 23:30 UTC on the 15th is 07:30 on the 16th in Manila.
        $make('2026-12-15 23:30:00');
        $make('2026-12-16 01:00:00', visitor: 'b');
        $make('2026-12-16 02:00:00', visitor: 'b');
        // In the previous 7-day period: one view.
        $make('2026-12-05 03:00:00');

        $report = app(CardInsightsReport::class)->build($card, 7, 'Asia/Manila');

        $this->assertSame(3, $report['daily']['2026-12-16']['views']);
        $this->assertSame(0, $report['daily']['2026-12-15']['views']);
        $this->assertSame(2, $report['uniques']);
        $this->assertSame(1, $report['previous'][CardEvent::VIEW]);
        $this->assertSame([1, 1, 1], [$report['hours'][7], $report['hours'][9], $report['hours'][10]]);
        $this->assertSame(2.0, CardInsightsReport::change(3, 1));
        $this->assertNull(CardInsightsReport::change(3, 0));
        Carbon::setTestNow();
    }

    public function test_the_range_is_limited_to_the_offered_choices(): void
    {
        $this->assertSame(7, CardInsightsReport::range('7'));
        $this->assertSame(90, CardInsightsReport::range(90));
        $this->assertSame(30, CardInsightsReport::range('3650'));
        $this->assertSame(30, CardInsightsReport::range(null));
    }
}
