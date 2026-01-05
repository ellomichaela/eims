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
        Schema::table('team_points', function (Blueprint $table) {
            $table->foreign(['point_id'], 'fk_point_id')->references(['id'])->on('points')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['team_id'], 'fk_team_point_id')->references(['id'])->on('teams')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('team_points', function (Blueprint $table) {
            $table->dropForeign('fk_point_id');
            $table->dropForeign('fk_team_point_id');
        });
    }
};
