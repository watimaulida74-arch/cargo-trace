<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracking_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->onDelete('cascade');
            $table->string('status'); // matching shipment status or sub-event
            $table->string('event_type'); // e.g., 'STATUS_UPDATE', 'CHECKPOINT', 'DEPARTURE', 'ARRIVAL', 'CUSTOMS_CLEARANCE', 'EXCEPTION'
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->string('location_name');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_exception')->default(false);
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->dateTime('event_time');
            $table->timestamps();

            $table->index(['shipment_id', 'event_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracking_events');
    }
};
