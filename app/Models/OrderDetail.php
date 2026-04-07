<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $fillable = [
        'order_id',
        'nama_produk',
        'qty',
        'berat',
        'satuan',
        'fee_jastip',
        'harga_satuan',
        'subtotal',
        'foto_barang',
        'foto_struk',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
