<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Services\CardInsights;
use App\Services\CardInsightsReport;
use App\Services\CardOwnerGate;
use App\Services\LinkPlatform;
use App\Services\WalletPass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * The card owner's Insights page, and the small endpoint the card page uses
 * to report clicks.
 *
 * Insights sits behind the same PIN unlock as "Manage this card" (see
 * CardOwnerGate). Asked for while locked, it sends the owner to the PIN form
 * and remembers where they were going, so one PIN entry lands them here.
 */
class NfcInsightsController extends Controller
{
    /** Session key the manage page reads after a successful unlock. */
    public const NEXT_KEY = 'nfc-next:';

    public function __construct(
        private readonly CardOwnerGate $gate,
        private readonly CardInsights $insights,
        private readonly CardInsightsReport $report,
        private readonly WalletPass $wallet,
    ) {}

    public function show(Request $request, Card $card): Response|RedirectResponse
    {
        if (! $this->gate->isUnlocked($request, $card)) {
            $request->session()->put(self::NEXT_KEY.$card->public_id, 'insights');

            return $this->noStore(redirect()
                ->route('nfc.manage', $card->public_id)
                ->with('status', 'Enter your card PIN to see its insights.'));
        }

        $days = CardInsightsReport::range($request->query('range'));

        return $this->noStore(response()->view('public.nfc-insights', [
            'card'      => $card,
            'report'    => $this->report->build($card, $days),
            'walletUrl' => $this->wallet->availableFor($card) ? route('nfc.wallet', $card->public_id) : null,
        ]));
    }

    /**
     * A click on the card page, sent by navigator.sendBeacon.
     *
     * The page sends only WHAT was clicked (a kind, and a link id for links);
     * the label and destination are read back from the card itself, so this
     * endpoint cannot be used to write arbitrary text into anyone's Insights.
     * Always answers 204 - a beacon has no one to read a reply.
     */
    public function track(Request $request, Card $card): Response
    {
        $kind = (string) $request->input('k');
        $profile = $card->profile;

        $target = match ($kind) {
            'link' => ($link = $card->activeNfcLinks()->whereKey((int) $request->input('id'))->first())
                ? [trim((string) $link->title) ?: 'Link', (string) $link->url]
                : null,
            'cta' => ($cta = $profile?->cta()) ? [$cta['label'], $cta['href']] : null,
            'call' => filled($profile?->phone) ? ['Call', null] : null,
            'email' => filled($profile?->email) ? ['Email', null] : null,
            'welcome' => filled($profile?->welcome_cta_label) && filled($profile?->welcome_cta_url)
                && LinkPlatform::safeHref((string) $profile->welcome_cta_url) !== '#'
                ? [(string) $profile->welcome_cta_label, (string) $profile->welcome_cta_url]
                : null,
            default => null,
        };

        if ($target !== null) {
            $this->insights->click($request, $card, $kind, $target[0], $target[1]);
        }

        return response()->noContent();
    }

    private function noStore(Response|RedirectResponse $response): Response|RedirectResponse
    {
        return $response
            ->header('Cache-Control', 'no-store, private, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
