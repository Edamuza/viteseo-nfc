<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * When a card's owner last proved their PIN, for the admin Users page.
 *
 * Owners have no accounts, so "signed in" means "unlocked their card with its
 * PIN" (CardOwnerGate::unlock). Before this column existed nothing recorded
 * that, so existing cards are backfilled from the latest thing we do know the
 * owner did: setting their personal PIN, or saving their profile. Those
 * backfilled values are a floor, not the true last sign-in.
 *
 * Also indexes card_events.created_at: the existing index leads with card_id,
 * and the Users page asks platform-wide questions ("events in the last 30
 * days") that would otherwise scan the whole table.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cards', function (Blueprint $table): void {
            $table->timestamp('last_owner_activity_at')->nullable()->after('pin_personalized_at');
            $table->index('last_owner_activity_at');
        });

        Schema::table('card_events', function (Blueprint $table): void {
            $table->index('created_at');
        });

        $latestEdits = DB::table('nfc_profile_edits')
            ->selectRaw('card_id, max(created_at) as at')
            ->groupBy('card_id')
            ->pluck('at', 'card_id');

        DB::table('cards')
            ->whereNotNull('pin_personalized_at')
            ->select(['id', 'pin_personalized_at'])
            ->orderBy('id')
            ->each(function (object $card) use ($latestEdits): void {
                $at = max((string) $card->pin_personalized_at, (string) ($latestEdits[$card->id] ?? ''));
                DB::table('cards')->where('id', $card->id)->update(['last_owner_activity_at' => $at]);
            });
    }

    public function down(): void
    {
        Schema::table('card_events', function (Blueprint $table): void {
            $table->dropIndex(['created_at']);
        });

        Schema::table('cards', function (Blueprint $table): void {
            $table->dropIndex(['last_owner_activity_at']);
            $table->dropColumn('last_owner_activity_at');
        });
    }
};
