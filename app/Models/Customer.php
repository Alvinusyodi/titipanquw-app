<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'nama_customer',
        'no_wa',
        'current_points',
        'lifetime_points',
    ];

    public function lastOrderTrip()
    {
        return $this->hasOneThrough(
            Trip::class,
            Order::class,
            'customer_id',
            'id',          
            'id',          
            'trip_id'     
        )->latest('orders.tanggal_order');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function rewardRedemptions()
    {
        return $this->hasMany(RewardRedemption::class);
    }

    public function pointHistories()
    {
        return $this->hasMany(PointHistori::class);
    }

    public function addPoints(int $points)
    {
        $this->increment('current_points', $points);   
        $this->increment('lifetime_points', $points);  
    }

    public function addPointsWithoutLifetime(int $points)
    {
        $this->increment('current_points', $points);
    }

    public function reducePoints(int $points)
    {
        $this->decrement('current_points', $points);
    }
}
