<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carriers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name');
            $table->enum('service_type', ['SEA_FREIGHT', 'AIR_FREIGHT', 'ROAD_TRANSPORT', 'MULTIMODAL'])->default('SEA_FREIGHT');
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('tracking_portal_url')->nullable();
            $table->enum('status', ['ACTIVE', 'SUSPENDED'])->default('ACTIVE');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carriers');
    }
};
