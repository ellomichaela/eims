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
        Schema::create('team_points', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->bigInteger('team_id')->index('fk_team_point_id');
            $table->bigInteger('point_id')->index('fk_point_id');
            $table->integer('points');
            $table->integer('quantity');
            $table->integer('total');
            $table->date('date');
            $table->string('remark')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->dateTime('updated_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_points');
    }
};
