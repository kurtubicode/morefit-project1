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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id('id_transaksi'); // Sesuai Class Diagram

            // Foreign Key ke user yang melakukan transaksi (bisa pelanggan)
            $table->foreignId('id_user')->constrained('users', 'id_user');

            // Foreign Key ke paket yang dibeli
            $table->foreignId('id_paket')->constrained('pakets', 'id_paket');

            $table->date('tgl_data');
            $table->integer('jumlah');
            $table->enum('metode_pembayaran', ['tunai', 'transfer', 'qris']);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
