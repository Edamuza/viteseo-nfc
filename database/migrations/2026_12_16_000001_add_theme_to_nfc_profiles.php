<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The visual style a Profile page renders in.
 *
 * Defaults to 'classic' so every card already live keeps the exact look it has
 * today; a value is only ever 'classic' or 'liquid-glass' (see ProfileTheme),
 * but the column is a plain short string rather than an enum column so a future
 * theme needs no schema change and an unknown value degrades to the default in
 * PHP instead of being rejected by the database.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nfc_profiles', function (Blueprint $table): void {
            $table->string('theme', 20)->default('classic')->after('brand_color');
        });
    }

    public function down(): void
    {
        Schema::table('nfc_profiles', function (Blueprint $table): void {
            $table->dropColumn('theme');
        });
    }
};
