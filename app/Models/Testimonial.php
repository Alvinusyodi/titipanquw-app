<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'nama',
        'role',
        'pesan',
        'rating',
        'foto',
        'is_active'
    ];
}
