<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cards', function (Blueprint $table): void {
            $table->enum('source', ['issued', 'own'])->default('issued');
            // An owner's label stays separate from the public links page title.
            $table->string('card_name', 80)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('cards', function (Blueprint $table): void {
            $table->dropColumn(['source', 'card_name']);
        });
    }
};
