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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id()->primary();
            $table->string('kode_booking')->unique();
            $table->string('nama');
            $table->string('whatsapp');
            $table->string('layanan');
            $table->date('deadline')->nullable();
            $table->text('brief')->nullable();
            $table->enum('status', ['PENDING', 'ACCEPTED', 'ON_PROGRESS', 'FINAL', 'REJECTED']);
            $table->string('link_desain')->nullable();
            $table->double('harga')->nullable();
            $table->double('total_dibayar')->nullable();
            $table->string('qr_pembayaran')->nullable();
            $table->enum('status_pembayaran', ['UNPAID', '50', '75', '80', 'PAID'])->nullable();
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
