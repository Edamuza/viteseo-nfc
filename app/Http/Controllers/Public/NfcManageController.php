<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Services\CardGenerationService;
use App\Services\CardOwnerGate;
use App\Services\PublicImageStorage;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;

/**
 * The card owner's self-service door: change what the card does (via the
 * setup forms, which honour the same unlock) and change its PIN. PIN-gated
 * with the same throttle discipline as the profile editor; configured cards
 * are exactly who this page is for.
 */
class NfcManageController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 900;

    public function __construct(
        private readonly CardGenerationService $cards,
        private readonly CardOwnerGate $gate,
    ) {}

    public function show(Request $request, Card $card): Response
    {
        return $this->noStore(response()->view('public.nfc-manage', [
            'card' => $card,
            'unlocked' => $this->gate->isUnlocked($request, $card),
        ]));
    }

    public function unlock(Request $request, Card $card): RedirectResponse
    {
        $key = $this->throttleKey($request, $card);

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            return $this->noStore(back()->withErrors([
                'activation_pin' => 'Too many incorrect attempts. Please try again in '
                    .ceil(RateLimiter::availableIn($key) / 60).' minute(s).',
            ]));
        }

        $rules = ['activation_pin' => ['required', 'string', 'digits:6']];

        // A card still on the universal PIN gets personalized as part of the
        // unlock: proving you know a PIN every customer was issued is not
        // proof of ownership worth keeping.
        if (! $card->pinIsPersonalized()) {
            $rules += $this->cards->newPinRules();
        }

        $data = $request->validate($rules, $this->cards->newPinMessages(), [
            'activation_pin' => 'card PIN',
            'new_pin' => 'new PIN',
        ]);

        if (! $this->cards->verifyPin($card, $data['activation_pin'])) {
            RateLimiter::hit($key, self::DECAY_SECONDS);

            return $this->noStore(back()
                ->withErrors(['activation_pin' => 'That PIN is not correct. Check it and try again.'])
                ->withInput($request->except(['activation_pin', 'new_pin', 'new_pin_confirmation'])));
        }

        RateLimiter::clear($key);

        if (isset($data['new_pin'])) {
            $this->cards->personalizePin($card, $data['new_pin']);
        }

        $this->gate->unlock($request, $card);

        // Only known owner pages are valid return destinations.
        $next = $request->session()->pull(NfcInsightsController::NEXT_KEY.$card->public_id);

        return $this->noStore(redirect()->route(match ($next) {
            'insights' => 'nfc.insights',
            'write' => 'nfc.write',
            default => 'nfc.manage',
        }, $card));
    }

    public function write(Request $request, Card $card, QrCodeService $qr): Response|RedirectResponse
    {
        if (! $this->gate->isUnlocked($request, $card)) {
            $request->session()->put(NfcInsightsController::NEXT_KEY.$card->public_id, 'write');

            return $this->noStore(redirect()->route('nfc.manage', $card)
                ->with('status', 'Enter your PIN to write to your tag.'));
        }

        // The regular card QR points to /q. Here the QR must match the tag.
        $address = $card->nfcUrl();

        return $this->noStore(response()->view('public.nfc-write', [
            'card' => $card,
            'address' => $address,
            'qrSvg' => $qr->svg($address),
        ]));
    }

    public function destroy(Request $request, Card $card, PublicImageStorage $images): Response|RedirectResponse
    {
        abort_unless($card->isOwnerAdded() && $this->gate->isUnlocked($request, $card), 403);

        $validator = Validator::make($request->all(), [
            'delete_pin' => ['required', 'string', 'digits:6'],
            'confirm_delete' => ['accepted'],
        ], [
            'delete_pin.*' => 'Enter your 6-digit PIN.',
            'confirm_delete.accepted' => 'Check the box to confirm deletion.',
        ]);

        if ($validator->fails()) {
            return $this->noStore(redirect()->route('nfc.manage', $card)->withErrors($validator));
        }

        $paths = DB::transaction(function () use ($card, $validator): ?array {
            $locked = Card::query()->lockForUpdate()->findOrFail($card->id);
            abort_unless($locked->isOwnerAdded() && $locked->pinIsPersonalized(), 403);

            if (! $this->cards->verifyPin($locked, $validator->validated()['delete_pin'])) {
                return null;
            }

            // Capture current images and any retained for reverting edits
            // before the foreign keys cascade to every child row.
            $paths = [
                $locked->nfc_logo_path, $locked->contactProfile?->photo_path,
                $locked->profile?->avatar_path, $locked->profile?->cover_path,
            ];
            foreach ($locked->profileEdits()->select('snapshot')->cursor() as $edit) {
                $paths[] = data_get($edit->snapshot, 'profile.avatar_path');
                $paths[] = data_get($edit->snapshot, 'profile.cover_path');
            }
            $locked->delete();

            return array_unique(array_filter($paths, 'is_string'));
        });

        if ($paths === null) {
            return $this->noStore(redirect()->route('nfc.manage', $card)
                ->withErrors(['delete_pin' => 'That PIN is not correct.']));
        }

        foreach ($paths as $path) {
            $images->forget($path, $card);
        }

        return $this->noStore(response()->view('public.nfc-deleted'));
    }

    public function changePin(Request $request, Card $card): RedirectResponse
    {
        abort_unless($this->gate->isUnlocked($request, $card), 403);

        $data = $request->validate(
            $this->cards->newPinRules(),
            $this->cards->newPinMessages(),
            ['new_pin' => 'new PIN']
        );

        $this->cards->personalizePin($card, $data['new_pin']);
        // The new PIN locks out every other phone; keep this one unlocked.
        $this->gate->unlock($request, $card);

        return $this->noStore(back()->with('status', 'Your card PIN has been changed.'));
    }

    private function throttleKey(Request $request, Card $card): string
    {
        return 'nfc-manage|'.$card->public_id.'|'.$request->ip();
    }

    private function noStore(Response|RedirectResponse $response): Response|RedirectResponse
    {
        return $response
            ->header('Cache-Control', 'no-store, private, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
