<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration ini membuat tabel booking sebagai catatan pesanan tiket user.
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('flight_id')->constrained()->cascadeOnDelete();
            $table->string('booking_code')->unique();
            $table->string('passenger_name');
            $table->string('email');
            $table->string('phone', 30);
            $table->enum('class', ['economy', 'business', 'first'])->default('economy');
            $table->string('seat_number', 10);
            $table->decimal('total_price', 12, 2);
            $table->enum('payment_method', ['bank_transfer', 'e_wallet'])->nullable();
            $table->string('payment_channel', 50)->nullable();
            $table->string('payment_destination_name')->nullable();
            $table->string('payment_destination_number', 50)->nullable();
            $table->enum('payment_status', ['pending', 'paid', 'rejected'])->default('pending');
            $table->string('payment_proof')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->text('admin_note')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
