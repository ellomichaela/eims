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
        Schema::table('teams', function (Blueprint $table) {
            $table->foreign(['cesa_id'])->references(['id'])->on('cesas')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['team_leader_student_id'])->references(['id'])->on('students')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropForeign('teams_cesa_id_foreign');
            $table->dropForeign('teams_team_leader_student_id_foreign');
        });
    }
};
