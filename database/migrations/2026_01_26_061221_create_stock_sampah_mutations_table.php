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
        Schema::create('stock_sampah_mutations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_sampah');
            $table->enum('tipe', ['masuk', 'keluar']);
            $table->decimal('berat', 12, 3);
            $table->string('sumber')->nullable();
            $table->unsignedBigInteger('ref_id')->nullable();
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_sampah')
                ->references('id')
                ->on('sampahs')
                ->cascadeOnDelete();

            $table->index(['id_sampah', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_sampah_mutations');
    }
};
