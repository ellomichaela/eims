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
        Schema::create('created_events', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->bigInteger('event_id')->index('created_events_event_id_foreign');
            $table->bigInteger('cesa_id')->index('created_events_cesa_id_foreign');
            $table->bigInteger('facilitator_student_id')->nullable()->index('created_events_facilitator_student_id_foreign');
            $table->bigInteger('venue_id')->nullable()->index('created_events_venue_id_foreign');
            $table->timestamp('created_at')->useCurrent();
            $table->dateTime('updated_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('created_events');
    }
};
