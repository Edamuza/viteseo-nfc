<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CardController;
use App\Http\Controllers\Admin\CardProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\NfcToolsController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\SitePageController;
use App\Http\Controllers\Admin\StickerTemplateController;
use App\Http\Controllers\Public\AddCardController;
use App\Http\Controllers\Public\DeployVersionController;
use App\Http\Controllers\Public\NfcController;
use App\Http\Controllers\Public\NfcHomeScreenController;
use App\Http\Controllers\Public\NfcInsightsController;
use App\Http\Controllers\Public\NfcManageController;
use App\Http\Controllers\Public\NfcProfileEditController;
use App\Http\Controllers\Public\NfcWalletController;
use App\Http\Controllers\Public\QrController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public card routes
|--------------------------------------------------------------------------
| These are the only routes a person who scans or taps a card ever reaches.
| They expose no card inventory, no admin surface and no internal IDs.
| Cards bind by public_id (see Card::getRouteKeyName), so an unknown or
| guessed id yields a plain 404.
*/

Route::get('/', fn () => response()->view('public.landing'))->name('home');

Route::view('/add-card', 'public.add-card')->name('add-card');
Route::post('/add-card/lookup', [AddCardController::class, 'lookup'])
    ->middleware('throttle:20,1,add-card-lookup')->name('add-card.lookup');
Route::post('/add-card', AddCardController::class)->middleware('throttle:30,1,add-card')->name('add-card.store');

// The commit this server runs, for CI to confirm a deploy landed.
Route::get('/deploy/version', DeployVersionController::class)->name('deploy.version');
// The landing page was previewed here before it became the home page;
// links shared during the preview still land on it.
Route::permanentRedirect('/landing', '/');

// QR - exactly one destination, ever.
Route::get('/q/{card}',       [QrController::class, 'show'])->name('qr.show');
Route::post('/q/{card}',      [QrController::class, 'store'])->middleware('throttle:20,1')->name('qr.store');
Route::get('/q/{card}/done',  [QrController::class, 'done'])->name('qr.done');

// NFC - zero / one / many links.
Route::get('/n/{card}',       [NfcController::class, 'show'])->name('nfc.show');
Route::post('/n/{card}',      [NfcController::class, 'store'])->middleware('throttle:20,1')->name('nfc.store');

// Self-service setup for an unconfigured card, in three steps: the tap shows
// a chooser (1), each choice asks for the PIN (2), and only then the details
// form (3). The mode is only ever changed by a POST from an unlocked session
// or one carrying the correct activation PIN.
Route::get('/n/{card}/setup/{mode}', [NfcController::class, 'setupForm'])
    ->whereIn('mode', ['links', 'phone', 'contact'])
    ->name('nfc.setup');
Route::post('/n/{card}/setup/{mode}/unlock', [NfcController::class, 'unlockSetup'])
    ->whereIn('mode', ['links', 'phone', 'contact'])
    ->middleware('throttle:20,1')
    ->name('nfc.setup.unlock');
Route::post('/n/{card}/setup/phone',   [NfcController::class, 'storePhone'])->middleware('throttle:20,1')->name('nfc.setup.phone');
Route::post('/n/{card}/setup/contact', [NfcController::class, 'storeContact'])->middleware('throttle:20,1')->name('nfc.setup.contact');

// Owner self-service: change what a LIVE card does, or change its PIN.
// Everything behind one PIN unlock shared with the setup forms above.
Route::get('/n/{card}/manage',         [NfcManageController::class, 'show'])->name('nfc.manage');
Route::post('/n/{card}/manage/unlock', [NfcManageController::class, 'unlock'])->middleware('throttle:20,1')->name('nfc.manage.unlock');
Route::post('/n/{card}/manage/pin',    [NfcManageController::class, 'changePin'])->middleware('throttle:20,1')->name('nfc.manage.pin');
Route::get('/n/{card}/write', [NfcManageController::class, 'write'])->name('nfc.write');
Route::post('/n/{card}/manage/delete', [NfcManageController::class, 'destroy'])
    ->middleware('throttle:5,15,delete-card')->name('nfc.manage.delete');
Route::get('/n/{card}/done',  [NfcController::class, 'done'])->name('nfc.done');
Route::get('/n/{card}/qr.png', [NfcController::class, 'profileQr'])->name('nfc.profile.qr');
Route::get('/n/{card}/edit', [NfcProfileEditController::class, 'edit'])->name('nfc.profile.edit');
Route::post('/n/{card}/edit/unlock', [NfcProfileEditController::class, 'unlock'])
    ->middleware('throttle:20,1')
    ->name('nfc.profile.edit.unlock');
Route::patch('/n/{card}/edit', [NfcProfileEditController::class, 'update'])
    ->middleware('throttle:20,1')
    ->name('nfc.profile.edit.update');

// Digital contact card download. Generated from the database on every request,
// so contact details can change without ever rewriting the physical NFC tag.
Route::get('/n/{card}/contact.vcf', [NfcController::class, 'vcard'])->name('nfc.vcard');
Route::get('/n/{card}/profile.vcf', [NfcController::class, 'profileVcard'])->name('nfc.profile.vcard');

// Owner Insights: traffic of this card, behind the same PIN unlock as manage.
Route::get('/n/{card}/insights', [NfcInsightsController::class, 'show'])->name('nfc.insights');
// Click beacons from the card page. Throttled per visitor; answers 204 always.
Route::post('/n/{card}/t', [NfcInsightsController::class, 'track'])->middleware('throttle:60,1')->name('nfc.track');
// Apple Wallet pass. 404 until config/wallet.php has a signing certificate.
Route::get('/n/{card}/wallet.pkpass', [NfcWalletController::class, 'download'])->middleware('throttle:20,1')->name('nfc.wallet');
// Save the card to a phone's home screen: free, no Apple or Google account.
Route::get('/n/{card}/manifest.webmanifest', [NfcHomeScreenController::class, 'manifest'])->name('nfc.manifest');
Route::get('/n/{card}/icon-{size}.png', [NfcHomeScreenController::class, 'icon'])->whereNumber('size')->name('nfc.icon');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
| No registration route exists. Accounts come from `php artisan nfc:admin:create`.
| Every state change is POST/PATCH/DELETE - there are no state-changing GETs.
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/cards/generate', [DashboardController::class, 'generate'])->name('cards.generate');
        Route::post('/cards/make-brand-new', [DashboardController::class, 'makeBrandNew'])->name('cards.brand-new.bulk');

        Route::get('/users', [UsersController::class, 'index'])->name('users');
        Route::get('/nfc-tools', [NfcToolsController::class, 'index'])->name('nfc-tools');
        Route::get('/site-pages', [SitePageController::class, 'index'])->name('site-pages.index');
        Route::patch('/site-pages/{sitePage:key}', [SitePageController::class, 'update'])->name('site-pages.update');

        Route::get('/sticker-templates', [StickerTemplateController::class, 'index'])->name('sticker-templates.index');
        Route::post('/sticker-templates', [StickerTemplateController::class, 'store'])->name('sticker-templates.store');
        Route::patch('/sticker-templates/{template}', [StickerTemplateController::class, 'update'])->name('sticker-templates.update');
        Route::post('/sticker-templates/{template}/activate', [StickerTemplateController::class, 'activate'])->name('sticker-templates.activate');
        Route::delete('/sticker-templates/{template}', [StickerTemplateController::class, 'destroy'])->name('sticker-templates.destroy');

        Route::post('/export/qr-zip',              [ExportController::class, 'qrZip'])->name('export.qr-zip');
        Route::post('/export/sticker-templates',   [ExportController::class, 'stickerTemplates'])->name('export.sticker-templates');
        Route::post('/export/activation-manifest', [ExportController::class, 'activationManifest'])->name('export.activation');

        Route::prefix('cards/{card}')->name('cards.')->group(function () {
            Route::get('/', [CardController::class, 'show'])->name('show');

            Route::get('/qr.svg', [CardController::class, 'downloadSvg'])->name('qr.svg');
            Route::get('/qr.png', [CardController::class, 'downloadPng'])->name('qr.png');
            Route::get('/sticker-template.zip', [CardController::class, 'downloadStickerTemplate'])->name('sticker.download');

            Route::patch('/qr',  [CardController::class, 'setQrDestination'])->name('qr.set');
            Route::delete('/qr', [CardController::class, 'resetQr'])->name('qr.reset');

            // NFC mode + per-mode payloads. Switching mode never deletes another
            // mode's data; each mode has its own explicit delete action.
            Route::patch('/nfc-mode', [CardController::class, 'setNfcMode'])->name('nfc.mode');

            Route::patch('/contact',        [CardController::class, 'updateContactProfile'])->name('contact.update');
            Route::delete('/contact',       [CardController::class, 'deleteContactProfile'])->name('contact.delete');
            Route::delete('/contact/photo', [CardController::class, 'deleteContactPhoto'])->name('contact.photo.delete');

            Route::patch('/profile',  [CardProfileController::class, 'update'])->name('profile.update');
            Route::delete('/profile', [CardProfileController::class, 'destroy'])->name('profile.delete');
            Route::delete('/profile/avatar', [CardProfileController::class, 'destroyAvatar'])->name('profile.avatar.delete');
            Route::post('/profile/revert', [CardProfileController::class, 'revert'])->name('profile.revert');

            Route::patch('/phone',  [CardController::class, 'updatePhone'])->name('phone.update');
            Route::delete('/phone', [CardController::class, 'deletePhone'])->name('phone.delete');

            Route::patch('/email',  [CardController::class, 'updateEmail'])->name('email.update');
            Route::delete('/email', [CardController::class, 'deleteEmail'])->name('email.delete');

            // One route for the whole table. Per-row save, per-row delete and
            // the two move endpoints are gone: the editor submits every row it
            // has, in the order it has them, so a drag needs no request at all.
            Route::patch('/nfc-links', [CardController::class, 'saveNfcLinks'])->name('nfc.links.save');
            Route::delete('/nfc',                        [CardController::class, 'resetNfc'])->name('nfc.reset');

            // No PIN regeneration route: every card uses the universal PIN.
            Route::post('/pin/reveal', [CardController::class, 'revealPin'])->name('pin.reveal');
            Route::post('/pin/reset',  [CardController::class, 'resetPin'])->name('pin.reset');

            Route::delete('/reset', [CardController::class, 'resetCard'])->name('reset');
            Route::post('/make-brand-new', [CardController::class, 'makeBrandNew'])->name('brand-new');
        });
    });
});
