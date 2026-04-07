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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('trip_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->date('tanggal_order');
            $table->text('alamat');
            $table->bigInteger('ongkir')->default(0);
            $table->bigInteger('total_fee_jastip')->default(0);
            $table->bigInteger('total_harga')->default(0);
            $table->bigInteger('total_dibayar')->default(0);
            $table->bigInteger('sisa_pembayaran')->default(0);
            $table->enum('status_pembayaran', ['unpaid', 'paid', 'dp', 'cancelled'])
                ->default('unpaid');
            $table->enum('status_pengiriman', ['pending', 'packing', 'shipped', 'completed'])
                ->default('pending');
            $table->dateTime('tanggal_bayar')->nullable();
            $table->string('no_resi')->nullable();
            $table->integer('total_poin_didapat')->default(0);
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
