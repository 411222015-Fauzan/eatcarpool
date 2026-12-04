<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nama',
    'no_hp',
    'no_sim',
    'status'
])]
class Driver extends Model
{
    public function bookings()
    {
        return $this->hasMany(VehicleBooking::class);
    }
}
