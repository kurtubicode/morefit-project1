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
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id('id_pelanggan'); // Sesuai Class Diagram

            // Foreign Key ke tabel users
            $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');

            $table->date('tgl_bergabung');
            $table->date('tgl_selesai_paket')->nullable();
            $table->string('bb', 10)->nullable(); // 'bb' = Berat Badan
            $table->string('tb', 10)->nullable(); // 'tb' = Tinggi Badan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggans');
    }
};
