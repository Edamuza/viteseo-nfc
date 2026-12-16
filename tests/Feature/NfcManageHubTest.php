<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Services\CardGenerationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Manage is the owner's one place for their card: the public page links to
 * it, and editing is reached from inside it with a single PIN entry.
 */
class NfcManageHubTest extends TestCase
{
    use RefreshDatabase;

    private function profileCard(string $theme = 'classic'): Card
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        $card->profile()->save($card->profile()->make(['display_name' => 'Uriel Papa', 'theme' => $theme]));
        $card->forceFill(['nfc_mode' => 'profile'])->save();

        return $card->fresh();
    }

    private function unlock(Card $card): void
    {
        $this->post('/n/'.$card->public_id.'/manage/unlock', [
            'activation_pin' => '000000',
            'new_pin'        => '445566', 'new_pin_confirmation' => '445566',
        ])->assertRedirect('/n/'.$card->public_id.'/manage');
    }

    public function test_both_profile_styles_link_to_manage_and_not_straight_to_the_editor(): void
    {
        foreach (['classic', 'liquid-glass'] as $theme) {
            $card = $this->profileCard($theme);
            $body = $this->get('/n/'.$card->public_id)->assertOk()->getContent();

            $this->assertSame(1, preg_match('#<div class="menu-panel">(.*?)</div>#s', $body, $m), $theme);
            $this->assertStringContainsString('href="'.route('nfc.manage', $card->public_id).'"', $m[1], $theme);
            $this->assertStringContainsString('Manage card', $m[1], $theme);
            $this->assertStringNotContainsString(route('nfc.profile.edit', $card->public_id).'"', $body, $theme);
        }
    }

    public function test_locked_manage_asks_for_the_pin_and_hides_the_editor(): void
    {
        $card = $this->profileCard();

        $this->get('/n/'.$card->public_id.'/manage')
            ->assertOk()
            ->assertSee('Manage your card')
            ->assertSee('name="activation_pin"', false)
            ->assertDontSee('Edit your profile');
    }

    public function test_unlocked_manage_leads_with_editing_and_the_same_unlock_opens_the_editor(): void
    {
        $card = $this->profileCard();
        $this->unlock($card);

        $body = $this->get('/n/'.$card->public_id.'/manage')
            ->assertOk()
            ->assertSee('Edit your profile')
            ->assertSee('href="'.route('nfc.profile.edit', $card->public_id).'"', false)
            ->getContent();

        // Editing comes before switching type and Insights.
        $this->assertLessThan(strpos($body, 'Change what your card does'), strpos($body, 'Edit your profile'));

        // No second PIN: the editor opens straight to the form.
        $this->get('/n/'.$card->public_id.'/edit')
            ->assertOk()
            ->assertSee('name="display_name"', false)
            ->assertDontSee('name="activation_pin"', false);
    }

    public function test_a_links_card_edits_its_links_from_manage(): void
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        $card->forceFill(['nfc_mode' => 'links'])->save();
        $card->nfcLinks()->create(['title' => 'Menu', 'url' => 'https://example.com', 'sort_order' => 0, 'is_active' => true]);
        $this->unlock($card);

        $this->get('/n/'.$card->public_id.'/manage')
            ->assertOk()
            ->assertSee('Edit your links')
            ->assertSee('href="'.route('nfc.setup', [$card->public_id, 'links']).'"', false);
    }
}
