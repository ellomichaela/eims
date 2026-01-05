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
        Schema::table('games', function (Blueprint $table) {
            $table->foreign(['venue_id'], 'fk_game_venue_id')->references(['id'])->on('venues')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['team1_id'])->references(['id'])->on('teams')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['team2_id'])->references(['id'])->on('teams')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['tournament_id'])->references(['id'])->on('tournaments')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['winner_id'])->references(['id'])->on('teams')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->dropForeign('fk_game_venue_id');
            $table->dropForeign('games_team1_id_foreign');
            $table->dropForeign('games_team2_id_foreign');
            $table->dropForeign('games_tournament_id_foreign');
            $table->dropForeign('games_winner_id_foreign');
        });
    }
};
