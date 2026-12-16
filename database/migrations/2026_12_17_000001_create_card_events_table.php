<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * One row per thing that happened to a card: a page view, a QR scan, a click,
 * a contact saved, a pass added to Apple Wallet. This is what the owner's
 * Insights page is built from.
 *
 * No IP address and no full user agent are ever stored. `visitor` is a short
 * hash keyed with a secret that changes every day (see CardInsights), so it can
 * count unique visitors within a day but cannot follow anyone across days or
 * be turned back into who they are. `country` is the two-letter code the CDN
 * already puts on the request.
 *
 * Clicked links are stored as a label and URL snapshot rather than a foreign
 * key: the profile editor rebuilds a card's link rows on every save, so a
 * link id would not survive the next edit and the history would go blank.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('card_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('card_id')->constrained('cards')->cascadeOnDelete();
            $table->string('type', 16);                 // view | qr_scan | click | contact_save | wallet_add
            $table->string('source', 12)->nullable();   // tap | qr | wallet | link   (views only)
            $table->string('device', 10)->nullable();   // ios | android | desktop | other
            $table->char('country', 2)->nullable();
            $table->string('target_kind', 10)->nullable();   // link | cta | call | email | welcome (clicks only)
            $table->string('target_label', 120)->nullable();
            $table->string('target_url', 500)->nullable();
            $table->string('visitor', 16);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['card_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('card_events');
    }
};
