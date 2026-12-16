<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\CardEvent;
use App\Services\CardGenerationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * "Add to Home Screen": the free, account-less way to keep a card on a phone.
 */
class HomeScreenTest extends TestCase
{
    use RefreshDatabase;

    private function profileCard(array $profile = []): Card
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        $card->forceFill(['nfc_mode' => 'profile'])->save();
        $card->profile()->save($card->profile()->make($profile + ['display_name' => 'Uriel Papa']));

        return $card->fresh();
    }

    public function test_the_card_page_links_its_manifest_icon_and_add_button(): void
    {
        $card = $this->profileCard();

        $this->get('/n/'.$card->public_id)
            ->assertOk()
            ->assertSee('<link rel="manifest" href="'.route('nfc.manifest', $card->public_id).'">', false)
            ->assertSee('rel="apple-touch-icon"', false)
            ->assertSee('<meta name="apple-mobile-web-app-title" content="Uriel Papa">', false)
            ->assertSee('data-a2hs', false)
            ->assertSee('Add to Home Screen');
    }

    public function test_the_manifest_opens_the_card_and_marks_home_screen_visits(): void
    {
        $card = $this->profileCard();

        $json = $this->get('/n/'.$card->public_id.'/manifest.webmanifest')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/manifest+json')
            ->json();

        $this->assertSame('Uriel Papa', $json['name']);
        $this->assertSame('Uriel Papa', $json['short_name']);
        $this->assertSame($card->nfcUrl().'?via=home', $json['start_url']);
        $this->assertSame('standalone', $json['display']);
        $this->assertCount(3, $json['icons']);
    }

    public function test_a_long_name_gets_a_short_label_under_the_icon(): void
    {
        $card = $this->profileCard(['display_name' => 'Maria Clara Santos-Dela Cruz']);

        $this->assertSame('Maria', $this->get('/n/'.$card->public_id.'/manifest.webmanifest')->json('short_name'));
    }

    public function test_the_icon_is_an_opaque_square_png_of_the_asked_size(): void
    {
        $card = $this->profileCard();

        $png = $this->get('/n/'.$card->public_id.'/icon-192.png')
            ->assertOk()->assertHeader('Content-Type', 'image/png')->getContent();

        $image = imagecreatefromstring($png);
        $this->assertSame([192, 192], [imagesx($image), imagesy($image)]);
        // Full-bleed: iOS would paint a transparent corner black.
        $this->assertSame(0, (imagecolorat($image, 0, 0) >> 24) & 0x7F);
    }

    public function test_the_icon_uses_the_owners_photo_when_there_is_one(): void
    {
        Storage::fake('public');
        $photo = imagecreatetruecolor(300, 200);
        imagefill($photo, 0, 0, imagecolorallocate($photo, 200, 30, 30));
        ob_start();
        imagejpeg($photo);
        Storage::disk('public')->put('profile-avatars/me.jpg', ob_get_clean());
        $card = $this->profileCard();
        // Not mass-assignable on purpose: only the upload code sets it.
        $card->profile->forceFill(['avatar_path' => 'profile-avatars/me.jpg'])->save();
        $card = $card->fresh();

        $image = imagecreatefromstring($this->get('/n/'.$card->public_id.'/icon-180.png')->assertOk()->getContent());
        $rgb = imagecolorat($image, 90, 90);

        $this->assertGreaterThan(150, ($rgb >> 16) & 0xFF, 'the photo\'s red, not the teal mark');
    }

    public function test_other_icon_sizes_are_refused(): void
    {
        $card = $this->profileCard();

        $this->get('/n/'.$card->public_id.'/icon-4000.png')->assertNotFound();
    }

    public function test_opening_from_the_home_screen_is_its_own_source_in_insights(): void
    {
        $card = $this->profileCard();

        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) Mobile/15E148'])
            ->get('/n/'.$card->public_id.'?via=home')->assertOk();

        $this->assertSame('home', CardEvent::sole()->source);
    }

    public function test_the_links_page_offers_it_too(): void
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        $card->forceFill(['nfc_mode' => 'links', 'nfc_page_title' => 'Cafe Uno'])->save();
        foreach (['Menu', 'Map'] as $i => $t) {
            $card->nfcLinks()->create(['title' => $t, 'url' => 'https://example.com/'.$i, 'sort_order' => $i, 'is_active' => true]);
        }

        $this->get('/n/'.$card->public_id)->assertOk()->assertSee('data-a2hs', false);
        $this->assertSame('Cafe Uno', $this->get('/n/'.$card->public_id.'/manifest.webmanifest')->json('name'));
    }
}
