<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id('Id_Pembayaran');
            $table->unsignedBigInteger('Id_Booking');
            $table->decimal('Total_Pembayaran', 10, 2);
            $table->enum('Metode_Pembayaran', ['cash', 'transfer', 'qris']);
            $table->enum('Status_Pembayaran', ['pending', 'paid', 'failed'])->default('pending');
            $table->timestamps();

            $table->foreign('Id_Booking')->references('Id_Booking')->on('bookings')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
