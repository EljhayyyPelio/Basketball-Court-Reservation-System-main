<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('payment_method')->default('cash')->after('total_price');   // cash, gcash
            $table->string('payment_status')->default('unpaid')->after('payment_method'); // unpaid, paid
            $table->string('payment_reference', 100)->nullable()->after('payment_status'); // GCash reference no.
            $table->timestamp('paid_at')->nullable()->after('payment_reference');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_status', 'payment_reference', 'paid_at']);
        });
    }
};
