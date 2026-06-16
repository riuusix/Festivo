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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('event_id')->constrained(); // Redundant tapi mempercepat query scanning

            $table->string('ticket_code')->unique(); // Kode unik untuk QR (ex: TIKET-USER-UNIQID)
            $table->boolean('is_checked_in')->default(false); // Status sudah masuk atau belum
            $table->timestamp('checked_in_at')->nullable(); // Kapan masuk venue

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
