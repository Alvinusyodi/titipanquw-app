<?php

namespace App\Models;

use App\Services\OrderService;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'trip_id',
        'customer_id',
        'tanggal_order',
        'alamat',
        'ongkir',
        'total_fee_jastip',
        'total_harga',
        'status_pembayaran',
        'status_pengiriman',
        'tanggal_bayar',
        'no_resi',
        'total_poin_didapat',
        'catatan_admin',
    ];

    protected $casts = [
        'tanggal_order' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function pointHistories()
    {
        return $this->hasMany(PointHistori::class, 'reference_id')
            ->where('reference_type', 'order');
    }

    // protected static function booted()
    // {
    //     static::updated(function ($order) {

    //         $customer = $order->customer;

    //         if ($order->isDirty('status_pembayaran')) {

    //             // Hitung semua poin dari order yang status paid
    //             $lifetimePoints = $customer->orders()
    //                 ->where('status_pembayaran', 'paid')
    //                 ->sum('total_poin_didapat');

    //             // Update lifetime_points langsung
    //             $customer->update(['lifetime_points' => $lifetimePoints]);

    //             // Hitung current_points
    //             if ($order->status_pembayaran === 'paid') {
    //                 // + poin baru untuk current_points
    //                 $customer->increment('current_points', $order->total_poin_didapat);
    //             } else {
    //                 // - poin current yang sebelumnya
    //                 $customer->decrement('current_points', $order->total_poin_didapat);
    //                 if($customer->current_points < 0) {
    //                     $customer->current_points = 0;
    //                     $customer->save();
    //                 }
    //             }
    //         }
    //     });
    // }

    protected static function booted()
    {
        static::updated(function ($order) {
            app(OrderService::class)->handleUpdate($order);
        });
    }
}
