<?php

namespace App\Services;

use App\Models\Card;
use App\Models\CardEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Records what happens to a card, for its owner's Insights page.
 *
 * Two rules shape everything here:
 *
 * 1. Recording can never break a tap. A card's public page is the product;
 *    analytics is a side note on it. Every write is wrapped so a database
 *    hiccup costs one data point, never the visitor's page.
 *
 * 2. Nobody is followed. No IP address or user agent is stored. A visitor is a
 *    16-character HMAC of card + IP + user agent, keyed with a secret derived
 *    from the app key AND today's date - so it can tell two views from the
 *    same phone apart from two phones today, and nothing at all tomorrow.
 *
 * Not counted: crawlers and link-preview fetchers (the WhatsApp or Messenger
 * robot that unfurls a shared link is not a person), HEAD requests from link
 * checkers, and the card's own owner while their PIN unlock is active.
 */
class CardInsights
{
    /** Events older than this are pruned. A little over a year, for year-on-year. */
    public const RETENTION_DAYS = 400;

    /** Session key a QR scan leaves for the page view that follows it. */
    private const VIA_QR = 'nfc-via-qr:';

    /**
     * User agents that are not a person looking at a card. Link-preview robots
     * matter most: one link pasted into a group chat would otherwise count as a
     * view per app that unfurled it.
     */
    // Only the robots' own names: a person reading inside the LinkedIn, X or
    // Instagram app carries that app's name in their agent too ("LinkedInApp",
    // "Twitter for iPhone") and must still count. Slack, Discord, Pinterest,
    // LinkedIn, X and Telegram previewers all end in "bot"; Skype's says
    // "Preview"; WhatsApp's previewer is "WhatsApp/x.y" while its in-app
    // browser presents as plain Safari or Chrome.
    // (?<!cu): CUBOT is an Android phone brand, and its owners are people.
    private const NOT_A_PERSON = '/(?<!cu)bot\b|bot\/|crawl|spider|slurp|preview|facebookexternalhit|meta-externalagent'
        .'|whatsapp\/|embedly|vkshare|bitly|curl\/|wget\/|python|httpclient|okhttp|go-http|java\/'
        .'|libwww|headlesschrome|lighthouse|pingdom|uptime/i';

    public function __construct(private readonly CardOwnerGate $gate) {}

    /** A page of this card was opened. */
    public function view(Request $request, Card $card): void
    {
        $this->record($request, $card, CardEvent::VIEW, ['source' => $this->source($request, $card)]);
    }

    /**
     * The printed QR code was scanned. Leaves a one-shot note in the session so
     * the card page the scan redirects to is attributed to the QR, without
     * changing the printed URL or where it redirects.
     */
    public function qrScan(Request $request, Card $card): void
    {
        // Only when the QR leads to this card's own page: a QR pointing at an
        // outside site would otherwise leave the note behind, and the same
        // visitor's next NFC tap would be miscounted as a scan.
        if ($request->hasSession() && rtrim((string) $card->qr_destination, '/') === $card->nfcUrl()) {
            $request->session()->put(self::VIA_QR.$card->public_id, true);
        }

        $this->record($request, $card, CardEvent::QR_SCAN);
    }

    /** Someone tapped a link or button on the card page. */
    public function click(Request $request, Card $card, string $kind, string $label, ?string $url = null): void
    {
        $this->record($request, $card, CardEvent::CLICK, [
            'target_kind'  => $kind,
            'target_label' => mb_substr($label, 0, 120),
            'target_url'   => $url === null ? null : mb_substr($url, 0, 500),
        ]);
    }

    /** The visitor downloaded the contact card. */
    public function contactSave(Request $request, Card $card): void
    {
        $this->record($request, $card, CardEvent::CONTACT_SAVE);
    }

    /** The visitor downloaded the Apple Wallet pass. */
    public function walletAdd(Request $request, Card $card): void
    {
        $this->record($request, $card, CardEvent::WALLET_ADD);
    }

    /** @param array<string, string|null> $extra */
    private function record(Request $request, Card $card, string $type, array $extra = []): void
    {
        try {
            if (! $this->isAPerson($request) || $this->isTheOwner($request, $card)) {
                return;
            }

            CardEvent::create([
                'card_id' => $card->id,
                'type'    => $type,
                'device'  => $this->device((string) $request->userAgent()),
                'country' => $this->country($request),
                'visitor' => $this->visitor($request, $card),
            ] + $extra);

            $this->pruneOccasionally();
        } catch (Throwable $e) {
            // Losing one data point is fine; breaking a live card page is not.
            Log::warning('Card insight not recorded', ['card' => $card->public_id, 'error' => $e->getMessage()]);
        }
    }

    public function isAPerson(Request $request): bool
    {
        $agent = (string) $request->userAgent();

        return ! $request->isMethod('HEAD')
            && $agent !== ''
            && preg_match(self::NOT_A_PERSON, $agent) !== 1;
    }

    private function isTheOwner(Request $request, Card $card): bool
    {
        return $request->hasSession() && $this->gate->isUnlocked($request, $card);
    }

    /**
     * How the visitor got here: the Wallet pass's barcode carries ?via=wallet,
     * a QR scan leaves its session note, an outside page leaves a referrer, and
     * an NFC tap leaves nothing at all - so "tap" honestly means "tap or a link
     * opened with no referrer".
     */
    // ?via=home is the start URL of a card saved to a phone's home screen.
    private function source(Request $request, Card $card): string
    {
        if (in_array($request->query('via'), ['wallet', 'home'], true)) {
            return (string) $request->query('via');
        }

        if ($request->hasSession() && $request->session()->pull(self::VIA_QR.$card->public_id)) {
            return 'qr';
        }

        $referrer = (string) parse_url((string) $request->headers->get('referer'), PHP_URL_HOST);

        if ($referrer !== '' && strcasecmp($referrer, $request->getHost()) !== 0) {
            return 'link';
        }

        return 'tap';
    }

    public function device(string $agent): string
    {
        return match (true) {
            preg_match('/iphone|ipad|ipod/i', $agent) === 1        => 'ios',
            preg_match('/android/i', $agent) === 1                 => 'android',
            preg_match('/windows|macintosh|x11|cros/i', $agent) === 1 => 'desktop',
            default                                                => 'other',
        };
    }

    /** The CDN's country code, when it gave a real one (XX unknown, T1 Tor). */
    private function country(Request $request): ?string
    {
        $code = strtoupper((string) $request->headers->get('CF-IPCountry'));

        return preg_match('/^[A-Z]{2}$/', $code) === 1 && ! in_array($code, ['XX', 'T1'], true) ? $code : null;
    }

    private function visitor(Request $request, Card $card): string
    {
        // Behind Cloudflare the edge's own address is what reaches the app;
        // the visitor's is in this header. Hashed below, never stored.
        $ip = (string) ($request->headers->get('CF-Connecting-IP') ?: $request->ip());

        $dailyKey = hash_hmac('sha256', 'card-insights|'.now()->utc()->toDateString(), (string) config('app.key'));

        return substr(hash_hmac('sha256', $card->id.'|'.$ip.'|'.$request->userAgent(), $dailyKey), 0, 16);
    }

    /**
     * Retention without a scheduler: roughly one write in 500 clears out events
     * past RETENTION_DAYS. The server runs no cron for this app, and a lottery
     * keeps the table bounded without adding one.
     */
    private function pruneOccasionally(): void
    {
        if (random_int(1, 500) === 1) {
            CardEvent::query()->where('created_at', '<', now()->subDays(self::RETENTION_DAYS))->delete();
        }
    }
}
