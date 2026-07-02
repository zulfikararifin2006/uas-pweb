<?php

// app/Models/Pelanggan.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $fillable = ['nama', 'email', 'telepon'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
