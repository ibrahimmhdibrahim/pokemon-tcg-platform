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
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->string('tcgdex_id', 50)->unique();
            $table->foreignId('set_id')->constrained();
            $table->string('local_id', 30);
            $table->unique(['set_id', 'local_id']);
            $table->string('name', 150);
            $table->string('category', 20);
            $table->string('rarity', 100)->nullable();
            $table->string('illustrator', 150)->nullable();
            $table->string('image_url', 500)->nullable();
            $table->string('regulation_mark', 5)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
