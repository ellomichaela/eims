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
        Schema::create('games', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->unsignedBigInteger('tournament_id')->index('games_tournament_id_foreign');
            $table->bigInteger('team1_id')->nullable()->index('schedules_team_one_team_id_foreign');
            $table->bigInteger('team2_id')->nullable()->index('schedules_team_two_team_id_foreign');
            $table->integer('game_number');
            $table->integer('round');
            $table->enum('bracket', ['winners', 'losers', 'final'])->nullable();
            $table->integer('team1_score')->nullable();
            $table->integer('team2_score')->nullable();
            $table->bigInteger('winner_id')->nullable()->index('games_winner_id_foreign');
            $table->date('date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->binary('signature')->nullable();
            $table->bigInteger('venue_id')->nullable()->index('fk_game_venue_id');
            $table->timestamp('created_at')->useCurrent();
            $table->dateTime('updated_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
