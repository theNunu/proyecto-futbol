<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {    //MUCHOS A MUCHOS
        Schema::create('team_players', function (Blueprint $table) {
            $table->id('team_player_id');

            // Relaciones
            //si el id es un entero
            $table->foreignId('team_id')->constrained('teams', 'team_id')->cascadeOnDelete();
             //si el id es un uuid
            $table->foreignUuid('player_id')->constrained('players', 'player_id')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_players');
    }
};
