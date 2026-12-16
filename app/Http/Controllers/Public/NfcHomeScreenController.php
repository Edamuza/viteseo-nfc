<?php

namespace App\Http\Controllers\Public;

use App\Enums\NfcMode;
use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Services\CardIcon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * What a phone needs to save a card to its home screen: a web app manifest
 * and a square icon. No Apple or Google account is involved - this is the
 * free stand-in for a Wallet pass.
 *
 * The saved icon opens the card's own page with ?via=home, so Insights can
 * count visits from the home screen separately.
 */
class NfcHomeScreenController extends Controller
{
    public function __construct(private readonly CardIcon $icons) {}

    /** Name shown under the icon: the person on a profile, or the page's own title. */
    public static function appName(Card $card): string
    {
        $name = $card->nfcMode() === NfcMode::Profile
            ? trim((string) $card->profile?->display_name)
            : trim((string) $card->nfc_page_title);

        return mb_substr($name !== '' ? $name : 'My card', 0, 40);
    }

    /**
     * Changes whenever the photo does, so a phone fetching the icon again
     * never keeps the old face. Part of the icon URL, never trusted as input.
     */
    public function iconVersion(Card $card): string
    {
        return substr(md5((string) $this->icons->photoPath($card).'|'.$card->profile?->updated_at), 0, 8);
    }

    public function manifest(Card $card): JsonResponse
    {
        $name = self::appName($card);
        $short = mb_strlen($name) <= 12 ? $name : (string) strtok($name, ' ');
        $v = $this->iconVersion($card);

        return response()->json([
            'name'             => $name,
            'short_name'       => mb_substr($short, 0, 12),
            'start_url'        => $card->nfcUrl().'?via=home',
            'scope'            => $card->nfcUrl(),
            'id'               => $card->nfcUrl(),
            'display'          => 'standalone',
            'background_color' => '#ffffff',
            'theme_color'      => $card->profile?->brandColor() ?? '#ffffff',
            'icons'            => array_map(fn (int $size) => [
                'src'     => route('nfc.icon', [$card->public_id, $size]).'?v='.$v,
                'sizes'   => "{$size}x{$size}",
                'type'    => 'image/png',
                'purpose' => 'any',
            ], CardIcon::APP_SIZES),
        ], 200, [
            'Content-Type'  => 'application/manifest+json',
            'Cache-Control' => 'public, max-age=300',
            'X-Robots-Tag'  => 'noindex, nofollow',
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    public function icon(Card $card, int $size): Response
    {
        abort_unless(in_array($size, CardIcon::APP_SIZES, true), 404);

        return response($this->icons->appIcon($card, $size), 200, [
            'Content-Type'           => 'image/png',
            'Cache-Control'          => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
            'X-Robots-Tag'           => 'noindex, nofollow',
        ]);
    }
}
