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
        Schema::create('teams', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->string('name');
            $table->string('email');
            $table->string('password');
            $table->rememberToken();
            $table->binary('image');
            $table->bigInteger('team_leader_student_id')->index('teams_team_leader_student_id_foreign');
            $table->string('division');
            $table->bigInteger('cesa_id')->index('teams_cesa_id_foreign');
            $table->timestamp('created_at')->useCurrent();
            $table->dateTime('updated_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
