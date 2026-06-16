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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            // Relasi ke User (Pembeli) & Event
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();

            $table->string('transaction_code')->unique(); // Contoh: TRX-99281
            $table->integer('quantity'); // Jumlah tiket dibeli
            $table->decimal('total_amount', 12, 2); // Total harga

            // Status: PENDING (Menunggu 'simulasi'), PAID (Sukses), CANCELLED
            $table->enum('status', ['PENDING', 'PAID', 'CANCELLED'])->default('PENDING');

            // Tanggal bayar (diisi saat user klik tombol simulasi bayar)
            $table->timestamp('payment_date')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
