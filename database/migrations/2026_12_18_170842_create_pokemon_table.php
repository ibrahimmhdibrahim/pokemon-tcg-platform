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
        Schema::create('pokemon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('card_id')->unique()->constrained();
            $table->smallInteger('hp')->nullable();
            $table->string('stage', 30)->nullable();
            $table->string('suffix', 20)->nullable();
            $table->string('evolves_from', 150)->nullable();
            $table->smallInteger('retreat_cost')->default(0);
            $table->string('weakness_type', 30)->nullable();
            $table->string('weakness_modifier', 20)->nullable();
            $table->string('resistance_type', 30)->nullable();
            $table->string('resistance_modifier', 20)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pokemon');
    }
};
