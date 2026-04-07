<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    protected $fillable = [
        'nama_trip',
        'tanggal_berangkat',
        'tanggal_pulang',
        'catatan',
        'status_trip',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
