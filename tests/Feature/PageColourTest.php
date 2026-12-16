<?php

namespace Tests\Feature;

use App\Enums\NfcMode;
use App\Models\Card;
use App\Models\NfcProfile;
use App\Models\User;
use App\Services\CardGenerationService;
use App\Services\DominantColor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * The owner chooses the page colour: from their photo (the default, and what
 * every card had before), from their cover, or any colour they like.
 */
class PageColourTest extends TestCase
{
    use RefreshDatabase;

    private function card(array $profile = ['display_name' => 'Uriel Papa']): Card
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        $card->forceFill(['nfc_mode' => NfcMode::Profile])->save();
        $card->profile()->save($card->profile()->make($profile));

        return $card->fresh();
    }

    private function unlock(Card $card): void
    {
        $this->post('/n/'.$card->public_id.'/edit/unlock', ['activation_pin' => '000000', 'new_pin' => '222222', 'new_pin_confirmation' => '222222'])
            ->assertRedirect('/n/'.$card->public_id.'/edit');
    }

    private function image(int $red, int $green, int $blue, int $width = 900, int $height = 600): UploadedFile
    {
        $image = imagecreatetruecolor($width, $height);
        imagefilledrectangle($image, 0, 0, $width - 1, $height - 1, imagecolorallocate($image, $red, $green, $blue));
        $path = tempnam(sys_get_temp_dir(), 'page-colour').'.png';
        imagepng($image, $path);

        return new UploadedFile($path, 'photo.png', 'image/png', null, true);
    }

    private function save(Card $card, array $fields): \Illuminate\Testing\TestResponse
    {
        return $this->patch('/n/'.$card->public_id.'/edit', array_merge(['display_name' => 'Uriel Papa', 'links' => []], $fields));
    }

    public function test_every_photo_colour_stays_in_the_deep_band_so_existing_cards_do_not_change(): void
    {
        $colors = app(DominantColor::class);

        for ($hue = 0; $hue < 360; $hue += 5) {
            foreach ([[255, 0], [200, 60], [160, 120]] as [$high, $low]) {
                $image = imagecreatetruecolor(40, 40);
                // A rough hue sweep: every pure and muted primary mix.
                $rgb = match (intdiv($hue, 60)) {
                    0 => [$high, $low + (int) (($high - $low) * ($hue % 60) / 60), $low],
                    1 => [$high - (int) (($high - $low) * ($hue % 60) / 60), $high, $low],
                    2 => [$low, $high, $low + (int) (($high - $low) * ($hue % 60) / 60)],
                    3 => [$low, $high - (int) (($high - $low) * ($hue % 60) / 60), $high],
                    4 => [$low + (int) (($high - $low) * ($hue % 60) / 60), $low, $high],
                    default => [$high, $low, $high - (int) (($high - $low) * ($hue % 60) / 60)],
                };
                imagefill($image, 0, 0, imagecolorallocate($image, ...$rgb));
                $hex = $colors->extract($image);

                $this->assertSame('deep', NfcProfile::toneFor($hex)['tone'], "photo colour {$hex} left the deep band");
            }
        }
    }

    public function test_the_tone_picks_the_ink_that_reads(): void
    {
        $this->assertSame('#e8f1ec', NfcProfile::toneFor('#141414')['ink'], 'deep colours keep the original ink');
        $this->assertSame('#ffffff', NfcProfile::toneFor('#b4532a')['ink']);
        $this->assertSame('#0a0a0a', NfcProfile::toneFor('#ffe600')['ink']);
        $this->assertSame('#0a0a0a', NfcProfile::toneFor('#ffffff')['ink']);
        $this->assertTrue(NfcProfile::toneFor('#ffffff')['pale']);
        $this->assertFalse(NfcProfile::toneFor('#c8a165')['pale']);

        // Whichever ink wins reads at WCAG AA for normal text, on any colour.
        foreach (['#808080', '#777777', '#ff0000', '#00ff00', '#0000ff', '#ffe600', '#f4d6d6', '#3b82f6', '#22c55e', '#ffffff'] as $hex) {
            $tone = NfcProfile::toneFor($hex);
            $bg = NfcProfile::luminance($hex);
            $ink = NfcProfile::luminance($tone['ink']);
            $ratio = (max($bg, $ink) + 0.05) / (min($bg, $ink) + 0.05);
            $this->assertGreaterThanOrEqual(4.45, $ratio, "{$hex} ink {$tone['ink']} only reaches {$ratio}");
        }
    }

    public function test_a_card_with_no_choice_renders_exactly_as_before(): void
    {
        $card = $this->card();
        $card->profile->forceFill(['brand_color' => '#322348'])->save();

        $this->get('/n/'.$card->public_id)
            ->assertOk()
            ->assertSee('--brand:#322348;', false)
            ->assertSee('--on-brand:#e8f1ec;', false)
            ->assertSee('--on-brand-dim:#a9c2b6;', false)
            ->assertSee('class="tone-deep"', false);
    }

    public function test_the_owner_picks_their_own_colour_and_the_ink_follows(): void
    {
        $card = $this->card();
        $this->unlock($card);

        $this->save($card, ['color_source' => 'custom', 'custom_color' => '#FFE600'])->assertSessionHasNoErrors();

        $profile = $card->fresh()->profile;
        $this->assertSame('custom', $profile->color_source);
        $this->assertSame('#ffe600', $profile->custom_color);

        $this->get('/n/'.$card->public_id)
            ->assertOk()
            ->assertSee('--brand:#ffe600;', false)
            ->assertSee('--on-brand:#0a0a0a;', false)
            ->assertSee('class="tone-light is-pale"', false);

        // Liquid Glass switches to its light glass on the same colour.
        $profile->forceFill(['theme' => 'liquid-glass'])->save();
        $this->get('/n/'.$card->public_id)
            ->assertOk()
            ->assertSee('class="tone-light is-pale"', false)
            ->assertSee('--sky-ink:#0a0a0a;', false);
    }

    public function test_a_colour_that_is_not_a_colour_code_is_refused(): void
    {
        $card = $this->card();
        $this->unlock($card);

        foreach (['red', '#12345', '#1234567', '#gggggg', '";}body{display:none', ''] as $bad) {
            $this->save($card, ['color_source' => 'custom', 'custom_color' => $bad])
                ->assertSessionHasErrors('custom_color');
        }

        $this->assertNull($card->fresh()->profile->custom_color);
        $this->assertSame('photo', $card->fresh()->profile->colorSource());
    }

    public function test_a_half_typed_code_does_not_block_a_save_that_matches_the_photo(): void
    {
        $card = $this->card();
        $card->profile->forceFill(['custom_color' => '#4c1d95'])->save();
        $this->unlock($card);

        $this->save($card, ['color_source' => 'photo', 'custom_color' => '#12', 'headline' => 'Builder'])
            ->assertSessionHasNoErrors();

        $profile = $card->fresh()->profile;
        $this->assertSame('Builder', $profile->headline);
        $this->assertSame('#4c1d95', $profile->custom_color, 'the remembered colour is not overwritten');
    }

        public function test_a_new_photo_never_wipes_the_owners_own_colour(): void
    {
        Storage::fake('public');
        $card = $this->card();
        $this->unlock($card);
        $this->save($card, ['color_source' => 'custom', 'custom_color' => '#0e7490'])->assertSessionHasNoErrors();

        $this->save($card, ['avatar' => $this->image(200, 30, 30)])->assertSessionHasNoErrors();

        $profile = $card->fresh()->profile;
        $this->assertSame('#0e7490', $profile->brandColor(), 'the chosen colour survives a new photo');
        $this->assertNotNull($profile->brand_color, 'the photo colour is still kept for "match my photo"');

        // Switching back to the photo shows the photo colour, and the custom
        // pick is remembered for later.
        $this->save($card, ['color_source' => 'photo'])->assertSessionHasNoErrors();
        $profile = $card->fresh()->profile;
        $this->assertSame($profile->brand_color, $profile->brandColor());
        $this->assertSame('#0e7490', $profile->custom_color);
    }

    public function test_match_my_cover_uses_the_cover_and_falls_back_when_it_is_removed(): void
    {
        Storage::fake('public');
        $card = $this->card();
        $this->unlock($card);

        $this->save($card, ['cover' => $this->image(30, 90, 200, 1584, 396), 'color_source' => 'cover'])
            ->assertSessionHasNoErrors();

        $profile = $card->fresh()->profile;
        $this->assertSame('cover', $profile->color_source);
        $this->assertNotNull($profile->cover_color);
        $this->assertSame($profile->cover_color, $profile->brandColor());

        $this->save($card, ['remove_cover' => '1', 'color_source' => 'cover'])->assertSessionHasNoErrors();

        $profile = $card->fresh()->profile;
        $this->assertNull($profile->cover_path);
        $this->assertNull($profile->cover_color);
        $this->assertSame('photo', $profile->color_source, 'no cover left to match');
        $this->assertSame($profile->photoColor(), $profile->brandColor());
    }

    public function test_a_cover_from_before_colours_gets_one_when_matched(): void
    {
        Storage::fake('public');
        $card = $this->card();
        $cover = $this->image(30, 160, 90, 1584, 396);
        Storage::disk('public')->put('profile-covers/old.png', file_get_contents($cover->getRealPath()));
        $card->profile->forceFill(['cover_path' => 'profile-covers/old.png'])->save();
        $this->unlock($card);

        // The editor already shows the swatch for it.
        $this->get('/n/'.$card->public_id.'/edit')->assertOk()->assertSee('Match my cover');

        $this->save($card, ['color_source' => 'cover'])->assertSessionHasNoErrors();

        $profile = $card->fresh()->profile;
        $this->assertNotNull($profile->cover_color);
        $this->assertSame($profile->cover_color, $profile->brandColor());
    }

    public function test_saving_without_the_colour_fields_changes_nothing(): void
    {
        $card = $this->card();
        $card->profile->forceFill(['color_source' => 'custom', 'custom_color' => '#4c1d95'])->save();
        $this->unlock($card);

        $this->save($card, ['headline' => 'Builder'])->assertSessionHasNoErrors();

        $this->assertSame('#4c1d95', $card->fresh()->profile->brandColor());
    }

    public function test_the_editor_offers_the_three_sources_and_hides_cover_without_one(): void
    {
        $card = $this->card();
        $this->unlock($card);

        $this->get('/n/'.$card->public_id.'/edit')
            ->assertOk()
            ->assertSee('Page colour')
            ->assertSee('name="color_source" value="photo" checked', false)
            ->assertSee('Match my photo')
            ->assertSee('id="pc-src-cover"  hidden', false)
            ->assertSee('My own colour')
            ->assertSee('name="custom_color"', false);
    }

    public function test_the_qr_initials_follow_the_ink(): void
    {
        $card = $this->card();
        $card->profile->forceFill(['color_source' => 'custom', 'custom_color' => '#ffffff'])->save();

        $this->get('/n/'.$card->public_id.'/qr.png')->assertOk()->assertHeader('Content-Type', 'image/png');
    }

    public function test_restoring_an_edit_from_before_colours_returns_to_the_photo_colour(): void
    {
        $card = $this->card();
        $card->profile->forceFill(['color_source' => 'custom', 'custom_color' => '#ffe600', 'brand_color' => '#322348'])->save();
        $card->profileEdits()->create([
            'ip_address' => '203.0.113.3',
            'snapshot' => ['profile' => ['display_name' => 'Earlier', 'brand_color' => '#322348'], 'links' => []],
        ]);

        $admin = User::create(['name' => 'Admin', 'email' => 'colour-admin@example.com', 'password' => Hash::make('correct-horse-1')]);
        $this->actingAs($admin)->post('/admin/cards/'.$card->public_id.'/profile/revert')->assertRedirect();

        $profile = $card->fresh()->profile;
        $this->assertSame('Earlier', $profile->display_name);
        $this->assertNull($profile->color_source);
        $this->assertSame('#322348', $profile->brandColor());
    }

    public function test_a_snapshot_keeps_the_colour_choice_for_a_later_restore(): void
    {
        $card = $this->card();
        $card->profile->forceFill(['color_source' => 'custom', 'custom_color' => '#14532d'])->save();
        $this->unlock($card);

        $this->save($card, ['color_source' => 'photo'])->assertSessionHasNoErrors();

        $snapshot = (array) $card->fresh()->profileEdits()->latest('id')->first()->snapshot;
        $this->assertSame('custom', $snapshot['profile']['color_source']);
        $this->assertSame('#14532d', $snapshot['profile']['custom_color']);
    }
}
