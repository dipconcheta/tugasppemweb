<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id('Id_Booking');
            $table->unsignedBigInteger('Id_Customer');
            $table->unsignedBigInteger('Id_Service');
            $table->unsignedBigInteger('Id_Barber');
            $table->date('Tgl_Booking');
            $table->time('Jam_Booking');
            $table->enum('Status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();

            $table->foreign('Id_Customer')->references('Id_Customer')->on('users')->onDelete('cascade');
            $table->foreign('Id_Service')->references('Id_Layanan')->on('layanans')->onDelete('cascade');
            $table->foreign('Id_Barber')->references('Id_Barber')->on('barbers')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
