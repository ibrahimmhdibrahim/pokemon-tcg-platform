<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sets', function (Blueprint $table) {
            $table->id();
            $table->string('tcgdex_id', 50)->unique();
            $table->foreignId('series_id')->constrained();
            $table->string('name', 150);
            $table->date('release_date')->nullable();
            $table->smallInteger('official_card_count')->nullable();
            $table->smallInteger('total_card_count')->nullable();
            $table->string('logo_url', 500)->nullable();
            $table->string('symbol_url', 500)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sets');
    }
};
