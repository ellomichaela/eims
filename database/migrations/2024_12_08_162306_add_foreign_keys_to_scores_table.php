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
        Schema::table('scores', function (Blueprint $table) {
            $table->foreign(['game_id'], 'scores_schedule_id_foreign')->references(['id'])->on('games')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['team_id'], 'scores_team_one_team_id_foreign')->references(['id'])->on('teams')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scores', function (Blueprint $table) {
            $table->dropForeign('scores_schedule_id_foreign');
            $table->dropForeign('scores_team_one_team_id_foreign');
        });
    }
};
