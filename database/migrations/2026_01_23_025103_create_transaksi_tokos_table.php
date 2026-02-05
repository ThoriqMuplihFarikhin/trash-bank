<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_tokos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_akun_kas')
                ->constrained('akun_kas')
                ->cascadeOnDelete();

            $table->enum('tipe', ['masuk', 'keluar']);
            $table->string('judul');
            $table->decimal('nominal', 15, 2);

            $table->date('tanggal');

            $table->foreignId('id_user')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_tokos');
    }
};
