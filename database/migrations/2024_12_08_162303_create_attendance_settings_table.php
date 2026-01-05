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
        Schema::create('attendance_settings', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->decimal('fine_amount', 10, 0);
            $table->time('morning_login_start');
            $table->time('morning_login_end');
            $table->time('morning_logout_start');
            $table->time('morning_logout_end');
            $table->time('afternoon_login_start');
            $table->time('afternoon_login_end');
            $table->time('afternoon_logout_start');
            $table->time('afternoon_logout_end');
            $table->timestamp('created_at')->useCurrent();
            $table->dateTime('updated_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_settings');
    }
};
