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
        Schema::create('chats', function (Blueprint $table) {
            $table->id('id_chat'); // Sesuai Class Diagram

            // Foreign Key ke user pengirim
            $table->foreignId('id_pengirim')->constrained('users', 'id_user');

            // Foreign Key ke user penerima
            $table->foreignId('id_penerima')->constrained('users', 'id_user');

            $table->text('pesan');
            $table->dateTime('waktu_kirim');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};
