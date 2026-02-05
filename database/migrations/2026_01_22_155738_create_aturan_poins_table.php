<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aturan_poins', function (Blueprint $table) {
            $table->id();

            // Berlaku untuk (opsional)
            $table->foreignId('id_kategori_sampah')->nullable()
                ->constrained('kategori_sampahs')
                ->nullOnDelete();

            $table->foreignId('id_sampah')->nullable()
                ->constrained('sampahs')
                ->nullOnDelete();

            $table->decimal('berat', 10, 2);
            $table->string('satuan'); // kg, gram, pcs, dll
            $table->integer('jumlah_poin');

            $table->boolean('status')->default(true); // aktif / nonaktif
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aturan_poins');
    }
};
