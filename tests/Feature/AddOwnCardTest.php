<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\CardEvent;
use App\Models\StickerTemplate;
use App\Models\User;
use App\Services\CardGenerationService;
use App\Services\CardOwnerGate;
use App\Services\QrCodeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class AddOwnCardTest extends TestCase
{
    use RefreshDatabase;

    private const PIN = '042581';

    private const CREATE = ['new_pin' => self::PIN, 'new_pin_confirmation' => self::PIN];

    private const DELETE = ['delete_pin' => self::PIN, 'confirm_delete' => '1'];

    private function ownCard(): Card
    {
        $this->post('/add-card', self::CREATE)->assertRedirect();

        return Card::query()->where('source', 'own')->sole();
    }

    public function test_creation_uses_the_normal_generator_and_unlocks_write_manage_and_setup(): void
    {
        $cards = app(CardGenerationService::class);
        $issued = $cards->generate(1)->first()->refresh();
        $this->assertSame('issued', $issued->source);

        $this->get('/add-card')->assertOk()->assertSee('name="website"', false);
        $response = $this->post('/add-card', self::CREATE + ['card_name' => 'Work tag']);
        $card = Card::query()->where('source', 'own')->sole();

        $response->assertRedirect('/n/'.$card->public_id.'/write');
        $this->assertSame('OWN-0001', $card->card_number);
        $this->assertNotSame($issued->public_id, $card->public_id);
        $this->assertTrue($card->pinIsPersonalized());
        $this->assertTrue($cards->verifyPin($card, self::PIN));
        $this->assertFalse($cards->verifyPin($card, CardGenerationService::UNIVERSAL_PIN));
        $this->assertSame(self::PIN, $cards->revealPin($card));

        $this->get(route('nfc.write', $card))->assertOk()
            ->assertSee('Work tag')->assertSee('NFC Tools')
            ->assertSee('Write to my tag')
            ->assertSee(route('nfc.show', $card))
            ->assertSee(base64_encode(app(QrCodeService::class)->svg($card->nfcUrl())), false)
            ->assertSee(route('nfc.manage', $card));
        $this->get(route('nfc.manage', $card))->assertOk()
            ->assertSee(route('nfc.write', $card))->assertSee('Delete this card');
        $this->get(route('nfc.show', $card))->assertViewIs('public.nfc-choose')->assertDontSee('Work tag');
        $this->get(route('nfc.setup', [$card, 'links']))->assertViewIs('public.nfc-setup');
        $this->post(route('nfc.setup.phone', $card), ['nfc_phone_number' => '+639171234567'])
            ->assertRedirect(route('nfc.done', $card));
        $this->assertTrue($card->refresh()->nfcModeIsConfigured());
    }

    public function test_owner_additions_and_deletions_do_not_change_issued_numbers(): void
    {
        $cards = app(CardGenerationService::class);
        $this->assertSame('CARD-0001', $cards->generate(1)->first()->card_number);
        $own = $this->ownCard();
        $this->assertSame('CARD-0002', $cards->generate(1)->first()->card_number);
        $this->post('/add-card', self::CREATE)->assertRedirect();
        $second = Card::where('card_number', 'OWN-0002')->sole();
        $this->post(route('nfc.manage.delete', $second), self::DELETE)->assertOk();
        $this->assertSame('CARD-0003', $cards->generate(1)->first()->card_number);
        $this->assertModelExists($own);
    }

    public function test_generation_uses_the_highest_number_even_across_width_changes_and_out_of_order_rows(): void
    {
        $cards = app(CardGenerationService::class);
        [$first, $second] = $cards->generate(2);
        $first->update(['card_number' => 'CARD-10000']);
        $second->update(['card_number' => 'CARD-9999']);

        $this->assertSame('CARD-10001', $cards->generate(1)->first()->card_number);
    }

    public function test_admin_exports_exclude_owner_cards_even_with_an_old_print_number(): void
    {
        $issued = app(CardGenerationService::class)->generate(1)->first();
        $own = $this->ownCard();
        $own->update(['card_number' => 'CARD-0002']);
        $this->actingAs(User::factory()->create());
        $this->get('/admin')->assertOk()->assertSee('Owner-added')
            ->assertViewHas('stickerFrom', 1)->assertViewHas('stickerTo', 1);

        $this->post('/admin/export/activation-manifest')->assertOk()
            ->assertSee($issued->public_id)->assertDontSee($own->public_id)->assertDontSee(self::PIN);
        $this->post('/admin/export/sticker-templates', [
            'from' => 2, 'to' => 2, 'template_id' => StickerTemplate::active()->id,
        ])->assertSessionHasErrors('from');
        $this->post('/admin/export/qr-zip', ['public_ids' => [$own->public_id]])->assertNotFound();

        $file = $this->post('/admin/export/qr-zip')->assertOk()->getFile()->getPathname();
        $zip = new ZipArchive();
        $this->assertTrue($zip->open($file));
        try {
            $manifest = $zip->getFromName('manifest.csv');
            $this->assertStringContainsString($issued->public_id, $manifest);
            $this->assertStringNotContainsString($own->public_id, $manifest);
            $this->assertFalse($zip->locateName('svg/'.$own->assetBasename().'.svg'));
        } finally {
            $zip->close();
            unlink($file);
        }
    }

    public function test_admin_cannot_download_individual_print_assets_for_owner_cards(): void
    {
        $own = $this->ownCard();
        $this->actingAs(User::factory()->create());
        $this->get('/admin/cards/'.$own->public_id)->assertOk()
            ->assertDontSee('Download sticker template')->assertDontSee('Download SVG')->assertDontSee('Download PNG');
        foreach (['qr.svg', 'qr.png', 'sticker-template.zip'] as $asset) {
            $this->get('/admin/cards/'.$own->public_id.'/'.$asset)->assertNotFound();
        }
    }

    public function test_honeypot_silently_rejects_submission(): void
    {
        $this->post('/add-card', self::CREATE + ['website' => 'spam'])
            ->assertRedirect('/add-card')->assertSessionHasNoErrors();
        $this->assertDatabaseCount('cards', 0);
    }

    public function test_creation_is_limited_to_five_per_hour_per_ip(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/add-card', ['new_pin' => self::PIN])->assertSessionHasErrors('new_pin');
        }
        for ($i = 0; $i < 5; $i++) {
            $this->post('/add-card', self::CREATE)->assertRedirect();
        }
        $this->post('/add-card', self::CREATE)->assertTooManyRequests()->assertSee('Please try again in an hour.');
        $this->assertDatabaseCount('cards', 5);
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10'])->post('/add-card', self::CREATE)->assertRedirect();
        $this->assertDatabaseCount('cards', 6);
    }

    public function test_creation_has_an_hourly_site_limit_across_ips(): void
    {
        RateLimiter::increment('add-card:global', 3600, 199);
        $this->post('/add-card', self::CREATE)->assertRedirect();
        $this->withServerVariables(['REMOTE_ADDR' => '2001:db8::1'])->post('/add-card', self::CREATE)
            ->assertTooManyRequests()->assertSee('Please try again in an hour.');
        $this->assertDatabaseCount('cards', 1);
        $this->travel(3601)->seconds();
        $this->post('/add-card', self::CREATE)->assertRedirect();
        $this->assertDatabaseCount('cards', 2);
    }

    public function test_confirmation_must_match_and_the_default_pin_is_not_allowed(): void
    {
        foreach (['123456', '000000', '123'] as $pin) {
            $this->post('/add-card', [
                'new_pin' => $pin,
                'new_pin_confirmation' => $pin === '123456' ? '654321' : $pin,
            ])->assertSessionHasErrors('new_pin')
                ->assertSessionMissing('_old_input.new_pin')->assertSessionMissing('_old_input.new_pin_confirmation');
        }
        $this->assertDatabaseCount('cards', 0);
    }

    public function test_write_and_delete_need_a_current_unlock_and_unlock_returns_to_write(): void
    {
        $card = $this->ownCard();
        $this->travel(CardOwnerGate::UNLOCK_SECONDS + 1)->seconds();

        $this->get(route('nfc.write', $card))->assertRedirect(route('nfc.manage', $card));
        $this->get(route('nfc.manage', $card))->assertDontSee('Delete this card');
        $this->post(route('nfc.manage.delete', $card), self::DELETE)->assertForbidden();
        $this->post(route('nfc.manage.unlock', $card), ['activation_pin' => self::PIN])
            ->assertRedirect(route('nfc.write', $card));
        $this->get(route('nfc.write', $card))->assertOk();
    }

    public function test_deleting_an_own_card_removes_related_rows_and_current_and_historical_images(): void
    {
        $disk = Storage::fake('public');
        $card = $this->ownCard();
        $other = app(CardGenerationService::class)->generate(1)->first();
        $other->update(['nfc_logo_path' => 'other.jpg']);
        $disk->put('other.jpg', 'keep');

        $paths = ['logo.jpg', 'contact.jpg', 'avatar.jpg', 'cover.jpg', 'old-avatar.jpg', 'old-cover.jpg'];
        foreach ($paths as $path) {
            $disk->put($path, 'image');
        }

        $card->update(['nfc_logo_path' => 'logo.jpg']);
        $card->nfcLinks()->create(['title' => 'Website', 'url' => 'https://example.com']);
        $card->contactProfile()->make(['first_name' => 'Jane'])->forceFill(['photo_path' => 'contact.jpg'])->save();
        $card->profile()->make(['display_name' => 'Jane'])->forceFill([
            'avatar_path' => 'avatar.jpg', 'cover_path' => 'cover.jpg',
        ])->save();
        $card->profileEdits()->create([
            'ip_address' => '127.0.0.1',
            'snapshot' => ['profile' => ['avatar_path' => 'old-avatar.jpg', 'cover_path' => 'old-cover.jpg']],
        ]);
        CardEvent::create(['card_id' => $card->id, 'type' => CardEvent::VIEW, 'visitor' => 'visitor']);

        $this->post('/n/'.$card->public_id.'/manage/delete', self::DELETE)
            ->assertOk()->assertSee('Card deleted')->assertSee('Not found');
        $this->assertModelMissing($card);
        foreach (['nfc_links', 'nfc_contact_profiles', 'nfc_profiles', 'nfc_profile_edits', 'card_events'] as $table) {
            $this->assertDatabaseMissing($table, ['card_id' => $card->id]);
        }
        $disk->assertMissing($paths);
        $disk->assertExists('other.jpg');
        $this->assertModelExists($other);
        $this->get('/n/'.$card->public_id)->assertNotFound();
    }

    public function test_issued_cards_cannot_be_deleted_even_when_unlocked_with_the_right_pin(): void
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        $this->post(route('nfc.manage.unlock', $card), self::CREATE + ['activation_pin' => '000000'])
            ->assertRedirect(route('nfc.manage', $card));
        $this->get(route('nfc.manage', $card))->assertSee('Change PIN')->assertDontSee('Delete this card');
        $this->post(route('nfc.manage.delete', $card), self::DELETE)->assertForbidden();
        $this->assertModelExists($card);
    }

    public function test_deletion_requires_confirmation_and_rechecks_the_pin_with_a_throttle(): void
    {
        $card = $this->ownCard();
        $url = route('nfc.manage.delete', $card);
        $this->post($url, ['delete_pin' => self::PIN])->assertSessionHasErrors('confirm_delete');
        for ($i = 0; $i < 4; $i++) {
            $this->post($url, ['delete_pin' => '222222', 'confirm_delete' => '1'])
                ->assertSessionHasErrors('delete_pin')->assertSessionMissing('_old_input.delete_pin');
        }
        $this->post($url, self::DELETE)->assertTooManyRequests();
        $this->assertModelExists($card);
    }
}
