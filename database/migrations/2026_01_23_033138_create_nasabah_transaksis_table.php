<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nasabah_transaksis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_rekening')
                ->constrained('rekening_nasabahs')
                ->cascadeOnDelete();

            $table->enum('tipe', ['masuk', 'keluar']);
            $table->string('judul');

            $table->bigInteger('poin')->nullable();
            $table->decimal('saldo', 15, 2)->nullable();

            $table->string('sumber')->nullable(); // setoran, penarikan, koreksi, dll
            $table->date('tanggal');

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nasabah_transaksis');
    }
};
