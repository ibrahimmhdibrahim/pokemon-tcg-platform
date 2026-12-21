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
        Schema::create('attack_energy_costs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attack_id')->constrained();
            $table->string('energy_type', 30);
            $table->smallInteger('amount');
            $table->unique(['attack_id', 'energy_type']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attack_energy_costs');
    }
};
