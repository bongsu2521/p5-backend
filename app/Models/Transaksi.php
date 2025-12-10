<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'tanggal_pembelian',
        'total_harga',
        'fid_admin',
        'fid_produk',
        'detail',
        'total_keuntungan',
    ];

    public $timestamps = true;

    // Relasi ke produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'fid_produk');
    }
}