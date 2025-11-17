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
        Schema::create('jadwal_pts', function (Blueprint $table) {
            $table->id('id_jadwal_pt'); // Sesuai Class Diagram

            // Foreign Key ke PT yang punya jadwal
            $table->foreignId('id_pt')->constrained('pts', 'id_pt');

            // Foreign Key ke pelanggan yang memesan (bisa null jika jadwal masih kosong)
            $table->foreignId('id_pelanggan')->nullable()->constrained('pelanggans', 'id_pelanggan');

            $table->dateTime('waktu'); // Waktu mulai sesi
            $table->enum('status', ['tersedia', 'dipesan', 'selesai', 'dibatalkan']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_pts');
    }
};
