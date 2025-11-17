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
        Schema::create('jadwal_ruangans', function (Blueprint $table) {
            $table->id('id_jadwal_ruangan'); // Sesuai Class Diagram

            // Foreign Key ke pelanggan yang menyewa
            $table->foreignId('id_pelanggan')->constrained('pelanggans', 'id_pelanggan');

            // Foreign Key ke user (bisa kasir yg mencatat, atau pelanggan yg booking)
            $table->foreignId('id_user')->constrained('users', 'id_user');

            $table->date('tgl_sewa');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->enum('status', ['dipesan', 'selesai', 'dibatalkan']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_ruangans');
    }
};
