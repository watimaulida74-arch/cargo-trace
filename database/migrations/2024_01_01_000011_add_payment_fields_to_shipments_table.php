<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->string('payment_method', 50)->default('VA_BCA')->after('special_instructions');
            $table->decimal('shipping_cost', 14, 2)->default(25000000)->after('payment_method');
            $table->enum('payment_status', ['UNPAID', 'PENDING', 'PAID'])->default('UNPAID')->after('shipping_cost');
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'shipping_cost', 'payment_status']);
        });
    }
};
