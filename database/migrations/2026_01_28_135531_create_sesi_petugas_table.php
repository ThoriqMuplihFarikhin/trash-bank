<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sesi_petugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_petugas')->constrained('petugas')->cascadeOnDelete();
            $table->foreignId('id_akun_kas')->constrained('akun_kas')->cascadeOnDelete();

            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai')->nullable();

            $table->decimal('saldo_awal', 15, 2)->default(0);
            $table->decimal('saldo_akhir', 15, 2)->nullable();
            $table->decimal('selisih', 15, 2)->nullable();

            $table->enum('status', ['aktif', 'ditutup'])->default('aktif');

            $table->text('catatan_buka')->nullable();
            $table->text('catatan_tutup')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_petugas');
    }
};
