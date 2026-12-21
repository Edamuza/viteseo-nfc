<?php

namespace App\Services;

use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * One PIN unlock, one session, three doors.
 *
 * The profile editor, the manage page, and the mode-switch setup forms all
 * gate on "the person at this phone proved they know this card's PIN". That
 * proof lives here as a single per-card session timestamp, so unlocking on
 * the manage page also opens the setup forms it links to — asking for the
 * PIN again on every hop would train owners to type it reflexively.
 */
class CardOwnerGate
{
    /** Seconds an unlock stays valid; matches the profile editor's original. */
    public const UNLOCK_SECONDS = 1800;

    public function unlock(Request $request, Card $card): void
    {
        $request->session()->put($this->sessionKey($card), $this->sessionValue($card));

        // For the admin Users page: when did this owner last sign in? A raw
        // update, not a model save, so the card's updated_at stays a record
        // of changes to the card and an unlock is never one. Like insights,
        // a failed stamp must not cost the owner their unlock.
        try {
            DB::table('cards')->where('id', $card->id)->update(['last_owner_activity_at' => now()]);
        } catch (Throwable $e) {
            Log::warning('Owner activity not recorded', ['card' => $card->public_id, 'error' => $e->getMessage()]);
        }
    }

    public function isUnlocked(Request $request, Card $card): bool
    {
        $key = $this->sessionKey($card);
        [$timestamp, $fingerprint] = array_pad(explode('|', (string) $request->session()->get($key, ''), 2), 2, '');
        $timestamp = (int) $timestamp;

        // An unlock is tied to the PIN it was proved with. When the PIN
        // changes - the owner picks a new one, an admin resets it, or an admin
        // makes the card brand new for someone else - every other phone that
        // was unlocked with the old PIN is locked out at once, instead of
        // keeping up to UNLOCK_SECONDS of access to the next owner's card.
        if ($timestamp < now()->timestamp - self::UNLOCK_SECONDS
            || ! hash_equals($this->pinFingerprint($card), $fingerprint)) {
            $request->session()->forget($key);

            return false;
        }

        return $timestamp > 0;
    }

    /**
     * What an unlock stores: when, and a fingerprint of the PIN it was proved
     * with. Public so tests can start a session already unlocked.
     *
     * @return array<string, string>
     */
    public function sessionEntry(Card $card): array
    {
        return [$this->sessionKey($card) => $this->sessionValue($card)];
    }

    private function sessionValue(Card $card): string
    {
        return now()->timestamp.'|'.$this->pinFingerprint($card);
    }

    /** Short keyed digest of the PIN hash: changes whenever the PIN does. */
    private function pinFingerprint(Card $card): string
    {
        return substr(hash_hmac('sha256', (string) $card->activation_pin_hash, (string) config('app.key')), 0, 16);
    }

    private function sessionKey(Card $card): string
    {
        return 'nfc-owner:'.$card->public_id;
    }
}
