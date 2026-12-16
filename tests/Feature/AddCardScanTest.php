<?php

namespace Tests\Feature;

use App\Enums\NfcMode;
use App\Models\Card;
use App\Services\CardGenerationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AddCardScanTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_card_offers_scanning_pasting_and_skipping(): void
    {
        $this->get('/add-card')->assertOk()
            ->assertSeeText('Scan your card')
            ->assertSeeText('Scan my card')
            ->assertSeeText('Card’s web address')
            ->assertSeeText('Skip — my card is new or empty')
            ->assertSee('aria-live="polite"', false);
    }

    public function test_lookup_returns_only_the_manage_url_without_unlocking_the_card(): void
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        foreach ([$card->nfcUrl(), $card->nfcUrl().'/'] as $address) {
            $this->postJson('/add-card/lookup', compact('address'))
                ->assertOk()->assertExactJson(['found' => true, 'manage_url' => route('nfc.manage', $card)]);
        }
        $this->get(route('nfc.write', $card))->assertRedirect(route('nfc.manage', $card));
    }

    public function test_lookup_rejects_unknown_and_non_card_addresses(): void
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        $path = '/n/'.$card->public_id;
        $host = parse_url(config('app.url'), PHP_URL_HOST);
        foreach ([
            config('app.url').'/n/UNKNOWN1',
            'https://other.example'.$path,
            'https://'.$host.'.example'.$path,
            'https://'.$host.'@other.example'.$path,
            'ftp://'.$host.$path,
            $card->nfcUrl().'/manage',
            $card->qrUrl(),
            $path, 'garbage', [], null,
        ] as $address) {
            $this->postJson('/add-card/lookup', compact('address'))
                ->assertOk()->assertExactJson(['found' => false]);
        }
    }

    public function test_lookup_is_throttled_separately_from_creation(): void
    {
        for ($i = 0; $i < 20; $i++) {
            $this->postJson('/add-card/lookup')->assertOk();
        }

        $this->postJson('/add-card/lookup')->assertTooManyRequests();
        $this->post('/add-card')->assertSessionHasErrors('new_pin');
        $this->travel(61)->seconds();
        $this->postJson('/add-card/lookup')->assertOk();
    }

    public function test_the_browser_can_recover_its_draft_after_pin_errors_and_continue_to_setup(): void
    {
        $draft = (string) Str::uuid();
        $input = ['draft' => $draft, 'new_pin' => '143526'];
        $this->post('/add-card', $input)->assertSessionHasErrors('new_pin')
            ->assertSessionHas('_old_input.draft', $draft)->assertSessionMissing('_old_input.new_pin');

        $result = $this->post('/add-card', $input + ['new_pin_confirmation' => '143526']);
        $card = Card::sole();
        $result->assertRedirect(route('nfc.write', $card).'#items='.$draft);
        $this->get(route('nfc.write', $card))->assertSeeText('I’ll write it later')->assertSee(route('nfc.show', $card));
        $chooser = $this->get(route('nfc.show', $card))->assertViewIs('public.nfc-choose');
        foreach (NfcMode::selfSetup() as $mode) {
            $chooser->assertSeeText($mode->label());
        }
    }
}
