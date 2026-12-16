<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Services\CardInsights;
use App\Services\WalletPass;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Serves a card's Apple Wallet pass. Public, like the card's .vcf: the pass
 * holds nothing the card page does not already show. 404 when Wallet is not
 * configured for this platform or the card has no person to put on a pass.
 */
class NfcWalletController extends Controller
{
    public function __construct(
        private readonly WalletPass $wallet,
        private readonly CardInsights $insights,
    ) {}

    public function download(Request $request, Card $card): Response
    {
        abort_unless($this->wallet->availableFor($card), 404);

        try {
            $pass = $this->wallet->build($card);
        } catch (Throwable $e) {
            Log::error('Wallet pass could not be built', ['card' => $card->public_id, 'error' => $e->getMessage()]);
            abort(503, 'The Wallet pass is unavailable right now. Please try again later.');
        }

        $this->insights->walletAdd($request, $card);

        return response($pass, 200, [
            'Content-Type'           => WalletPass::MIME,
            'Content-Disposition'    => 'attachment; filename="'.$card->public_id.'.pkpass"',
            'Cache-Control'          => 'no-store, private, no-cache, must-revalidate, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
            'X-Robots-Tag'           => 'noindex, nofollow',
        ]);
    }
}
