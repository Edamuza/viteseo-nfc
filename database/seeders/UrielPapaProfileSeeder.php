<?php

namespace Database\Seeders;

use App\Enums\NfcMode;
use App\Enums\ProfileTheme;
use App\Models\Card;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Fill one card's Profile with Uriel Papa's urielpapa.com details and put it in
 * the Liquid Glass theme.
 *
 * This is the owner-run way to set a card up from the database side: it does
 * not touch the activation PIN or any gate, it just writes profile content to a
 * card the operator already controls. Point it at a card with
 *
 *   php artisan db:seed --class=UrielPapaProfileSeeder            # default card
 *   NFC_CARD=4WGUT9JH php artisan db:seed --class=UrielPapaProfileSeeder
 *
 * It is idempotent: the profile is updated in place and the links are rebuilt,
 * so running it twice leaves the same result. If the card is not in this
 * database it prints a line and changes nothing, rather than failing a deploy.
 *
 * Every value here is public, taken from urielpapa.com (the site's own words
 * and its schema.org Person block). No private contact detail is invented.
 */
class UrielPapaProfileSeeder extends Seeder
{
    /** The card this fills unless NFC_CARD overrides it. */
    private const DEFAULT_PUBLIC_ID = '4WGUT9JH';

    public function run(): void
    {
        $publicId = (string) (env('NFC_CARD') ?: self::DEFAULT_PUBLIC_ID);

        $card = Card::query()->where('public_id', $publicId)->first();

        if ($card === null) {
            $this->command?->warn("Card {$publicId} is not in this database; nothing seeded.");

            return;
        }

        DB::transaction(function () use ($card): void {
            $card->forceFill([
                'nfc_mode' => NfcMode::Profile,
                'nfc_configured_at' => $card->nfc_configured_at ?? now(),
            ])->save();

            $profile = $card->profile ?: $card->profile()->make();

            $profile->fill([
                'theme' => ProfileTheme::LiquidGlass->value,
                'display_name' => 'Uriel Papa',
                'headline' => 'Builder, AI Engineer, Full-Stack Developer and Technopreneur',
                'location' => 'Philippines',
                'tagline' => 'I see the problem. I build the solution. I grow the business.',
                'email' => 'work@urielpapa.com',
                'cta_label' => 'Book a call',
                'cta_url' => 'https://urielpapa.com/contact#work',
                'welcome_eyebrow' => 'Open to full-time roles',
                'welcome_heading' => 'Build. Automate. Shipped.',
                'welcome_body' => 'I build business websites, business systems and AI automation in '
                    .'the Philippines, with real numbers to show for it. AI does most of the typing; '
                    .'I make every decision that matters and check every change before it ships.',
                'welcome_cta_label' => 'See my projects',
                'welcome_cta_url' => 'https://urielpapa.com/projects',
            ]);

            $card->profile()->save($profile);

            $links = [
                ['title' => 'urielpapa.com', 'url' => 'https://urielpapa.com', 'icon' => 'web'],
                ['title' => 'LinkedIn', 'url' => 'https://www.linkedin.com/in/uriel-papa-vitese01/', 'icon' => 'linkedin'],
                ['title' => 'GitHub', 'url' => 'https://github.com/Edamuza', 'icon' => 'github'],
                ['title' => 'X', 'url' => 'https://x.com/its_uriel26', 'icon' => 'x'],
                ['title' => 'Instagram', 'url' => 'https://www.instagram.com/its_uriel26/', 'icon' => 'instagram'],
                ['title' => 'TikTok', 'url' => 'https://www.tiktok.com/@its_uriel26', 'icon' => 'tiktok'],
                ['title' => 'Facebook', 'url' => 'https://www.facebook.com/itsuriel26', 'icon' => 'facebook'],
            ];

            $card->nfcLinks()->delete();

            foreach ($links as $order => $link) {
                $card->nfcLinks()->create([
                    'title' => $link['title'],
                    'url' => $link['url'],
                    'icon' => $link['icon'],
                    'sort_order' => $order,
                    'is_active' => true,
                ]);
            }
        });

        $this->command?->info("Seeded Uriel Papa's Liquid Glass profile onto card {$publicId}.");
    }
}
