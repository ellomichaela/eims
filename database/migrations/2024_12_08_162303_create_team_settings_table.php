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
        Schema::create('team_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->decimal('fine_amount')->default(0);
            $table->time('morning_login_start')->nullable();
            $table->time('morning_login_end')->nullable();
            $table->time('morning_logout_start')->nullable();
            $table->time('morning_logout_end')->nullable();
            $table->time('afternoon_login_start')->nullable();
            $table->time('afternoon_login_end')->nullable();
            $table->time('afternoon_logout_start')->nullable();
            $table->time('afternoon_logout_end')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_settings');
    }
};
