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
        Schema::table('facilitators', function (Blueprint $table) {
            $table->foreign(['created_event_id'], 'fk_created_event_id')->references(['id'])->on('created_events')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['student_id'], 'students_id')->references(['id'])->on('students')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facilitators', function (Blueprint $table) {
            $table->dropForeign('fk_created_event_id');
            $table->dropForeign('students_id');
        });
    }
};
