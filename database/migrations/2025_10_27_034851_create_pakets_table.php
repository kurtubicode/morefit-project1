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
        Schema::create('pakets', function (Blueprint $table) {
            $table->id('id_paket'); // Sesuai Class Diagram
            $table->string('nama_paket', 255);
            $table->enum('jenis', ['gym', 'kelas']);
            $table->integer('durasi'); // misal: 30 (untuk 30 hari)
            $table->boolean('pake_pt')->default(false); // 0=Tanpa PT, 1=Dengan PT
            $table->integer('harga');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pakets');
    }
};
