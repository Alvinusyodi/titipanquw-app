<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PointHistori extends Model
{
    protected $fillable = [
        'customer_id',
        'points',
        'type',
        'reference_type',
        'reference_id',
        'description'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
