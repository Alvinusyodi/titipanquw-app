<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    protected $fillable = [
        'nama_reward',
        'deskripsi',
        'poin_dibutuhkan',
        'stok',
        'foto',
    ];

    public function redemptions()
    {
        return $this->hasMany(RewardRedemption::class);
    }
}
