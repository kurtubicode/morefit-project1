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
        Schema::create('presensis', function (Blueprint $table) {
            $table->id('id_presensi'); // Sesuai Class Diagram

            // Foreign Key ke user (PT atau Kasir)
            $table->foreignId('id_user')->constrained('users', 'id_user');

            $table->dateTime('waktu_masuk');
            $table->dateTime('waktu_keluar')->nullable(); // Nullable saat belum checkout
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensis');
    }
};
