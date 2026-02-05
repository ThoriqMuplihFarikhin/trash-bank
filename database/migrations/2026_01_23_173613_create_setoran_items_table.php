<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('setoran_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('setoran_id')
                ->constrained('setorans')
                ->cascadeOnDelete();

            $table->foreignId('id_sampah')
                ->constrained('sampahs')
                ->cascadeOnDelete();

            $table->decimal('berat', 12, 3);
            $table->string('satuan', 20);

            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('subtotal', 15, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setoran_items');
    }
};
