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
        Schema::create('log_pakets', function (Blueprint $table) {
            $table->id('id_log'); // Sesuai Class Diagram

            // Foreign Key ke paket yang diubah
            $table->foreignId('id_paket')->constrained('pakets', 'id_paket');

            // Foreign Key ke kasir yang mengubah
            $table->foreignId('id_kasir')->constrained('kasirs', 'id_kasir');

            $table->text('detail_perubahan');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_pakets');
    }
};
