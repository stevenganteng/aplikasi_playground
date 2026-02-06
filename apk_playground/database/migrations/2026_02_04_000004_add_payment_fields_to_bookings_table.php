<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('status'); // va_bank, qris, ewallet, cash
            $table->string('payment_channel')->nullable()->after('payment_method'); // BCA, Dana, dll.
            $table->string('payment_status')->default('unpaid')->after('payment_channel'); // unpaid, paid, canceled
            $table->text('payment_instructions')->nullable()->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_channel', 'payment_status', 'payment_instructions']);
        });
    }
};

