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
        Schema::create('progress', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->unsignedBigInteger('tournament_id')->index('progress_tournament_id_foreign');
            $table->bigInteger('team_id')->index('progress_team_id_foreign');
            $table->integer('wins')->default(0);
            $table->integer('losses')->default(0);
            $table->integer('points')->nullable();
            $table->timestamps();

            // Foreign key with ON DELETE CASCADE
            // $table->foreign('tournament_id')
            //     ->references('id')->on('tournaments')
            //     ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progress');
    }
};
