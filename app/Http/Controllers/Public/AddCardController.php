<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Services\CardGenerationService;
use App\Services\CardOwnerGate;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;

class AddCardController extends Controller
{
    public function lookup(Request $request): JsonResponse
    {
        $address = $request->input('address');
        $host = parse_url(config('app.url'), PHP_URL_HOST);
        $url = is_string($address) && filter_var($address, FILTER_VALIDATE_URL) ? parse_url($address) : false;

        if (! $url || ! $host || ! in_array(strtolower($url['scheme']), ['http', 'https'], true)
            || isset($url['user']) || strcasecmp($url['host'] ?? '', $host) !== 0
            || ! preg_match('~^/n/([a-zA-Z0-9_-]+)/?$~D', $url['path'] ?? '', $matches)
            || ! Card::where('public_id', $matches[1])->exists()) {
            return response()->json(['found' => false]);
        }

        return response()->json(['found' => true, 'manage_url' => route('nfc.manage', $matches[1])]);
    }

    public function __invoke(Request $request, CardGenerationService $cards, CardOwnerGate $gate): RedirectResponse|Response
    {
        if ($request->filled('website')) {
            return redirect()->route('add-card');
        }

        $validator = Validator::make($request->all(), [
            'card_name' => ['nullable', 'string', 'max:80'],
            'draft' => ['nullable', 'uuid'],
        ] + $cards->newPinRules(), $cards->newPinMessages(), ['new_pin' => 'PIN']);

        if ($validator->fails()) {
            // Never flash PINs back to the session as old form input.
            return redirect()->route('add-card')->withErrors($validator)
                ->withInput($request->only(array_diff(['card_name', 'draft'], $validator->errors()->keys())));
        }

        $data = $validator->validated();
        // Serialize the quota check and both hits so concurrent requests can't
        // spend the last slot twice. Only committed cards count.
        try {
            $card = Cache::lock('add-card:creation', 30)->block(3, fn () =>
                $this->createWithinLimits($cards, $data, $request->ip())
            );
        } catch (LockTimeoutException) {
            return response('Adding cards is busy. Please try again in a moment.', 429);
        }

        if (! $card) {
            return response('Too many cards have been added. Please try again in an hour.', 429);
        }

        $gate->unlock($request, $card);

        // Only an opaque key crosses the redirect. The items stay in this browser tab.
        $redirect = redirect()->route('nfc.write', $card);

        return isset($data['draft']) ? $redirect->withFragment('items='.$data['draft']) : $redirect;
    }

    private function createWithinLimits(CardGenerationService $cards, array $data, string $ip): ?Card
    {
        $ipKey = 'add-card:ip:'.$ip;
        $globalKey = 'add-card:global';
        if (RateLimiter::tooManyAttempts($ipKey, 5) || RateLimiter::tooManyAttempts($globalKey, 200)) {
            return null;
        }

        // A new card must never be visible with the factory PIN.
        $card = DB::transaction(function () use ($cards, $data): Card {
            $card = $cards->generate(1, ownerAdded: true)->first();
            $card->card_name = $data['card_name'] ?? null;
            $cards->personalizePin($card, $data['new_pin']);

            return $card;
        });

        RateLimiter::hit($ipKey, 3600);
        RateLimiter::hit($globalKey, 3600);

        return $card;
    }
}
