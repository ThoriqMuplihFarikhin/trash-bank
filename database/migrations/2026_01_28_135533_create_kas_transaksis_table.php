<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kas_transaksis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_sesi_petugas')->constrained('sesi_petugas')->cascadeOnDelete();
            $table->foreignId('id_akun_kas')->constrained('akun_kas')->cascadeOnDelete();
            $table->foreignId('id_kategori_kas')->constrained('kategori_kas')->cascadeOnDelete();
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();

            $table->enum('tipe', ['masuk', 'keluar']);
            $table->string('judul');
            $table->decimal('nominal', 15, 2);
            $table->dateTime('waktu');
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_transaksis');
    }
};
