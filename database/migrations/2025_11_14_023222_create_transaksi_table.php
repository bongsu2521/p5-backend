<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('transaksi', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal_pembelian');
        $table->string('total_harga', 255);
        $table->foreignId('fid_admin')->constrained('admin')->onDelete('cascade');
        $table->foreignId('fid_produk')->constrained('produk')->onDelete('cascade');
        $table->string('detail', 255)->nullable();
        $table->string('total_keuntungan', 255)->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};