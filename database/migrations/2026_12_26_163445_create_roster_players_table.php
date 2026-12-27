<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('roster_players', function (Blueprint $table) {
            $table->id('roster_player_id');

            // Relaciones

            //si el id es un uuid
            $table->foreignUuid('player_id')->constrained('players', 'player_id')->cascadeOnDelete();
            //si el id es un entero
            $table->foreignId('roster_id')->constrained('rosters', 'roster_id')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roster_players');
    }
};
