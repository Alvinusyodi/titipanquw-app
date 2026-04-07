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
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('nama_produk');
            $table->integer('qty');
            $table->bigInteger('harga_satuan')->default(0);
            $table->integer('fee_jastip')->default(0);
            $table->bigInteger('subtotal')->default(0);
            $table->string('foto_barang')->nullable();
            $table->string('foto_struk')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
