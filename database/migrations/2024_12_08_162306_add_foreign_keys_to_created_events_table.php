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
        Schema::table('created_events', function (Blueprint $table) {
            $table->foreign(['cesa_id'])->references(['id'])->on('cesas')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['event_id'])->references(['id'])->on('events')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['facilitator_student_id'])->references(['id'])->on('students')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['venue_id'])->references(['id'])->on('venues')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('created_events', function (Blueprint $table) {
            $table->dropForeign('created_events_cesa_id_foreign');
            $table->dropForeign('created_events_event_id_foreign');
            $table->dropForeign('created_events_facilitator_student_id_foreign');
            $table->dropForeign('created_events_venue_id_foreign');
        });
    }
};
