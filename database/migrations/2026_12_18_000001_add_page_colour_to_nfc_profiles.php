<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Where a Profile page's colour comes from.
 *
 * brand_color keeps its meaning - the colour taken from the owner's photo -
 * and these sit beside it, so a photo upload or removal can never wipe a
 * colour the owner chose:
 *
 *  - color_source: 'photo' (or null, every card live today), 'cover' or
 *    'custom'. NfcProfile::brandColor() resolves it.
 *  - custom_color: the owner's own pick, kept even while another source is
 *    used, so switching back restores it.
 *  - cover_color: the colour taken from the cover photo when it was uploaded.
 *
 * All nullable with no default: every existing card renders exactly as before.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nfc_profiles', function (Blueprint $table): void {
            $table->string('color_source', 10)->nullable()->after('brand_color');
            $table->string('custom_color', 7)->nullable()->after('color_source');
            $table->string('cover_color', 7)->nullable()->after('custom_color');
        });
    }

    public function down(): void
    {
        Schema::table('nfc_profiles', function (Blueprint $table): void {
            $table->dropColumn(['color_source', 'custom_color', 'cover_color']);
        });
    }
};
