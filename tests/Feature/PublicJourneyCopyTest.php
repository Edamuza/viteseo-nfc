<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Services\CardGenerationService;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicJourneyCopyTest extends TestCase
{
    use RefreshDatabase;

    private const STEPS = ['1. Choose', '2. Your PIN', '3. Your details'];

    public function test_the_home_page_uses_plain_language(): void
    {
        $this->plainPage('/');
    }

    public function test_owner_card_creation_writing_management_and_deletion_use_plain_language(): void
    {
        $this->plainPage('/add-card');
        $this->post('/add-card', ['new_pin' => '123456', 'new_pin_confirmation' => '123456'])->assertRedirect();
        $card = Card::sole();
        $this->plainPage(route('nfc.write', $card));
        $this->plainPage(route('nfc.manage', $card));
        $deleted = $this->post(route('nfc.manage.delete', $card), [
            'delete_pin' => '123456', 'confirm_delete' => '1',
        ])->assertOk()->assertViewIs('public.nfc-deleted');
        $this->assertPlainHtml($deleted->getContent(), 'Card deleted');
    }

    public function test_a_missing_page_explains_both_links_and_card_taps(): void
    {
        config(['app.debug' => false]);
        $this->get('/missing-page')->assertNotFound()->assertSeeText('We couldn’t find that page')
            ->assertSeeText('If you tapped a card, it may not be set up yet or may have been removed.');
    }

    public function test_the_chooser_starts_at_step_one(): void
    {
        $card = app(CardGenerationService::class)->generate(1)->first();

        $this->assertProgress('/n/'.$card->public_id, 1);
    }

    public static function setupPaths(): array
    {
        return [
            'links' => ['setup/links'],
            'contact' => ['setup/contact'],
            'phone' => ['setup/phone'],
            'profile' => ['edit'],
        ];
    }

    #[DataProvider('setupPaths')]
    public function test_unlocking_advances_the_single_progress_bar_to_details(string $path): void
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        $url = "/n/{$card->public_id}/{$path}";

        $pin = $this->assertProgress($url, 2);
        $this->assertSame('Card PIN', $pin->evaluate('normalize-space(//label[@for="activation_pin"])'));

        $this->post($url.'/unlock', [
            'activation_pin' => '000000',
            'new_pin' => '222222',
            'new_pin_confirmation' => '222222',
        ])->assertRedirect($url);

        $this->assertProgress($url, 3);
    }

    public function test_the_done_page_replaces_setup_progress_with_one_confirmation_and_a_next_step(): void
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        $url = '/n/'.$card->public_id;
        $this->post($url, [
            'activation_pin' => '000000',
            'new_pin' => '222222',
            'new_pin_confirmation' => '222222',
            'links' => [['title' => 'Website', 'url' => 'https://example.com']],
        ])->assertRedirect($url.'/done');

        $page = $this->plainPage($url.'/done');
        $this->assertCount(1, $page->query('//*[contains(concat(" ", normalize-space(@class), " "), " step-kicker ")]'));
        $this->assertSame('All set · Card is live', $page->evaluate('normalize-space(//p[contains(@class, "is-done")])'));
        $this->assertCount(0, $page->query('//ol[@class="steps"] | //*[@aria-current="step"]'));
        $this->assertStringContainsString('Tap your card on any phone to try it', $page->evaluate('string(//body)'));
    }

    public function test_qr_setup_shows_its_two_steps_once(): void
    {
        $card = app(CardGenerationService::class)->generate(1)->first();

        $this->assertProgress('/q/'.$card->public_id, 1, ['1. PIN & link', '2. Ready to scan']);
    }

    public static function pinForms(): array
    {
        return [
            'links' => ['/n/%s/setup/links', '/unlock'],
            'profile' => ['/n/%s/edit', '/unlock'],
            'QR' => ['/q/%s', ''],
        ];
    }

    #[DataProvider('pinForms')]
    public function test_incorrect_pin_errors_use_the_same_words_as_the_form(string $path, string $action): void
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        $url = sprintf($path, $card->public_id);
        $this->from($url)->post($url.$action, [
            'activation_pin' => '999999',
            'new_pin' => '222222',
            'new_pin_confirmation' => '222222',
            'destination' => 'https://example.com',
        ])->assertSessionHasErrors(['activation_pin' => 'That card PIN is not correct.']);

        $this->withCookie(session()->getName(), session()->getId());
        $page = $this->plainPage($url);
        $this->assertStringContainsString('That card PIN is not correct.', $page->evaluate('string(//*[@role="alert"])'));
    }

    private function assertProgress(string $url, int $step, array $labels = self::STEPS): DOMXPath
    {
        $page = $this->plainPage($url);
        $this->assertCount(0, $page->query('//*[contains(concat(" ", normalize-space(@class), " "), " step-kicker ")]'), $url);
        $this->assertCount(1, $page->query('//ol[@class="steps"]'), $url);
        $this->assertCount(1, $page->query('//*[@aria-current="step"]'), $url);
        $items = $page->query('//ol[@class="steps"]/li');
        $this->assertCount(count($labels), $items, $url);
        foreach ($items as $index => $item) {
            $this->assertSame($labels[$index], trim($item->textContent), $url);
            $this->assertSame($index + 1 === $step, $item->getAttribute('aria-current') === 'step', $url);
        }

        return $page;
    }

    private function plainPage(string $url): DOMXPath
    {
        return $this->assertPlainHtml($this->get($url)->assertOk()->getContent(), $url);
    }

    private function assertPlainHtml(string $html, string $url): DOMXPath
    {
        $document = new DOMDocument;
        $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $page = new DOMXPath($document);

        // Include inline messages. Word boundaries spare API names such as NDEFReader.
        // Keep the rendered text check too, for phrases split across elements.
        $copy = [$html];
        foreach ($page->query('//text()[not(ancestor::script or ancestor::style)] | //@aria-label | //@placeholder | //@alt') as $node) {
            $copy[] = $node->nodeValue;
        }
        $this->assertDoesNotMatchRegularExpression('/\b(?:NDEF|URI|payload|activation\s+PIN)\b/i', implode(' ', $copy), $url);

        return $page;
    }
}
