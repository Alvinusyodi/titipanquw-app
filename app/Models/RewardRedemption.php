<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\RewardRedemptionServices; 

class RewardRedemption extends Model
{
    protected $fillable = [
        'customer_id',
        'reward_id',
        'poin_digunakan',
        'status',
        'tanggal_redemption',
        'catatan',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function reward()
    {
        return $this->belongsTo(Reward::class);
    }

    protected static function booted()
    {
        static::updated(function ($redemption) {
            app(RewardRedemptionServices::class)->handleUpdate($redemption);
        });
    }

}
