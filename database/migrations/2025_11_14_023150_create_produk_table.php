<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id(); // Ini akan membuat kolom `id` sebagai primary key (bukan id_produk)
            $table->string('nama_produk', 255);
            $table->integer('stok');
            $table->string('modal', 255);
            $table->string('harga_jual', 255);
            $table->string('keuntungan', 255)->nullable();
            $table->foreignId('fid_kategori')->constrained('kategori')->onDelete('cascade');
            $table->string('gambar', 255)->nullable();
            $table->string('barcode')->unique(); // ✅ WAJIB ADA
            $table->text('deskripsi')->nullable();
            $table->enum('ketersediaan', ['tersedia', 'tidaktersedia']);
            $table->enum('estimasi', ['langsung_ambil', '7_hari_kerja']);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('produk');
    }
};