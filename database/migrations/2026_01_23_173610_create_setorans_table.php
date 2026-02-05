<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('setorans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_petugas')
                ->constrained('petugas')
                ->cascadeOnDelete();

            $table->foreignId('id_nasabah')
                ->nullable()
                ->constrained('nasabahs')
                ->nullOnDelete();

            $table->enum('jenis', ['donasi', 'pembelian']);
            $table->enum('metode', ['tunai', 'tabungan'])->nullable();

            $table->decimal('total_berat', 12, 3)->default(0);
            $table->decimal('total_nilai', 15, 2)->default(0);
            $table->integer('total_poin')->default(0);

            $table->dateTime('waktu_transaksi');
            $table->enum('status', ['selesai', 'dibatalkan'])->default('selesai');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setorans');
    }
};

