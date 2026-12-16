<?php

namespace Tests\Feature;

use App\Enums\ProfileTheme;
use App\Models\Card;
use App\Services\CardGenerationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The Liquid Glass theme is a second look over the same Profile data. These
 * pin the two things that make it safe: a card with no theme (every card that
 * existed before this feature) keeps the Classic look, and the new look renders
 * the very same fields.
 */
class ProfileThemeTest extends TestCase
{
    use RefreshDatabase;

    private function profileCard(array $profile = ['display_name' => 'Uriel Papa']): Card
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        $card->forceFill(['nfc_mode' => 'profile'])->save();
        $card->profile()->save($card->profile()->make($profile));

        return $card->fresh();
    }

    public function test_a_profile_with_no_stored_theme_falls_back_to_classic(): void
    {
        $profile = $this->profileCard()->profile;

        // The column defaults to 'classic', and an empty value would resolve to
        // it anyway: the default must never be the glass look by accident.
        $this->assertSame(ProfileTheme::Classic, $profile->theme());
        $this->assertSame(ProfileTheme::Classic, ProfileTheme::fromValue(''));
        $this->assertSame(ProfileTheme::Classic, ProfileTheme::fromValue('a-theme-that-was-removed'));
    }

    public function test_the_classic_theme_renders_the_classic_view(): void
    {
        $card = $this->profileCard();

        $this->get('/n/'.$card->public_id)
            ->assertOk()
            ->assertViewIs('public.nfc-profile')
            ->assertSee('Uriel Papa');
    }

    public function test_the_liquid_glass_theme_renders_its_own_view_with_the_same_data(): void
    {
        $card = $this->profileCard([
            'display_name' => 'Uriel Papa',
            'headline' => 'Builder and AI Engineer',
            'theme' => ProfileTheme::LiquidGlass->value,
        ]);

        $this->get('/n/'.$card->public_id)
            ->assertOk()
            ->assertViewIs('public.nfc-profile-liquid-glass')
            ->assertSee('Uriel Papa')
            ->assertSee('Builder and AI Engineer')
            // The frosted panels are the look's signature; a render that lost
            // the stylesheet would still pass the name assertions above.
            ->assertSee('backdrop-filter', false);
    }

    /** Unlock the editor the ordinary way: the card's activation PIN. */
    private function unlock(Card $card): void
    {
        $this->post('/n/'.$card->public_id.'/edit/unlock', [
            'activation_pin' => '000000',
            'new_pin' => '222222',
            'new_pin_confirmation' => '222222',
        ])->assertSessionHasNoErrors();
    }

    public function test_an_owner_can_switch_a_profiles_theme_through_the_editor(): void
    {
        $card = $this->profileCard();

        $this->unlock($card);

        $this->patch('/n/'.$card->public_id.'/edit', [
            'display_name' => 'Uriel Papa',
            'theme' => ProfileTheme::LiquidGlass->value,
            'links' => [],
        ])->assertSessionHasNoErrors();

        $this->assertSame(ProfileTheme::LiquidGlass, $card->fresh()->profile->theme());
    }

    public function test_an_unknown_theme_is_rejected_by_the_editor(): void
    {
        $card = $this->profileCard();

        $this->unlock($card);

        $this->patch('/n/'.$card->public_id.'/edit', [
            'display_name' => 'Uriel Papa',
            'theme' => 'neon-vapor',
            'links' => [],
        ])->assertSessionHasErrors('theme');
    }

    public function test_the_liquid_glass_theme_shows_the_owners_cover_photo(): void
    {
        $card = $this->profileCard(['display_name' => 'Uriel Papa', 'theme' => ProfileTheme::LiquidGlass->value]);

        $this->get('/n/'.$card->public_id)->assertOk()->assertDontSee('<div class="cover">', false);

        // Not mass-assignable on purpose: only the upload code sets it.
        $card->profile->forceFill(['cover_path' => 'profile-covers/abc.jpg'])->save();

        $this->get('/n/'.$card->public_id)
            ->assertOk()
            ->assertSee('<div class="cover"><img src="'.asset('storage/profile-covers/abc.jpg').'"', false)
            ->assertSee('class="g hero has-cover"', false)
            ->assertSee('.has-cover .cover{height:auto;aspect-ratio:4/1}', false);
    }

    public function test_cover_photos_take_the_linkedin_background_shape(): void
    {
        // Classic: the band takes 4:1 only when there is a cover photo.
        $card = $this->profileCard(['display_name' => 'Uriel Papa']);
        $card->profile->forceFill(['cover_path' => 'profile-covers/abc.jpg'])->save();

        $this->get('/n/'.$card->public_id)
            ->assertOk()
            ->assertSee('<div class="cover has-photo">', false)
            ->assertSee('.cover.has-photo{height:auto;aspect-ratio:4/1}', false);

        // The cropper frames 4:1 and saves LinkedIn's own banner size.
        $cropper = file_get_contents(resource_path('views/partials/cover-cropper.blade.php'));
        $this->assertStringContainsString('var OUT_W = 1584, OUT_H = 396;', $cropper);
        $this->assertStringContainsString('width="680" height="170"', $cropper);
        $this->assertStringContainsString('aspect-ratio:4/1', $cropper);
    }
}
