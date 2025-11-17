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
        Schema::create('riwayat_latihans', function (Blueprint $table) {
            $table->id('id_riwayat'); // Sesuai Class Diagram

            // Foreign Key ke PT
            $table->foreignId('id_pt')->constrained('pts', 'id_pt');

            // Foreign Key ke Pelanggan
            $table->foreignId('id_pelanggan')->constrained('pelanggans', 'id_pelanggan');

            $table->dateTime('tgl_latihan');
            $table->text('catatan_pt')->nullable();
            $table->text('catatan_pelanggan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_latihans');
    }
};
