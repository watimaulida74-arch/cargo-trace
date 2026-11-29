<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->onDelete('cascade');
            $table->string('item_name');
            $table->integer('quantity')->default(1);
            $table->decimal('weight_kg', 8, 2);
            $table->string('dimensions')->nullable(); // e.g. "120x80x160 cm"
            $table->string('cargo_category')->nullable(); // e.g. "Electronics", "Textile", "Perishable"
            $table->string('hs_code', 20)->nullable(); // Harmonized System tariff code
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_items');
    }
};
