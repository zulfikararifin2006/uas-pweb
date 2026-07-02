<?php

// app/Models/Lapangan.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lapangan extends Model
{
    protected $fillable = ['nama_lapangan', 'tipe', 'harga_per_jam'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
