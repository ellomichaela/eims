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
        Schema::create('attendances', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->bigInteger('team_member_id')->index('student_member_fk');
            $table->date('date');
            $table->time('morning_login')->nullable();
            $table->time('morning_logout')->nullable();
            $table->time('afternoon_login')->nullable();
            $table->time('afternoon_logout')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->dateTime('updated_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
