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
        Schema::create('users', function (Blueprint $table) {
            // $table->id();  <-- Kita ganti pakai id_user dari diagram
            $table->id('id_user'); // Sesuai Class Diagram 

            $table->string('username', 255)->unique(); // Sesuai Class Diagram 
            $table->string('email')->unique(); // Wajib untuk Breeze
            $table->string('password'); // Wajib untuk Breeze
            $table->string('nama_lengkap', 255)->nullable(); // Kolom custom dari Class Diagram Anda

            // Kolom custom dari Class Diagram Anda 
            $table->enum('jabatan', ['pelanggan', 'pt', 'kasir', 'manajer']);
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->boolean('status_akun')->default(true); // 1=Aktif, 0=Nonaktif

            // Kolom bawaan Breeze (berguna)
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps(); // (created_at & updated_at)
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
