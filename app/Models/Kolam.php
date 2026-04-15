<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kolam extends Model
{
    protected $fillable = ['nama','deskripsi','harga','gambar'];

public function bookings()
{
    return $this->hasMany(Booking::class);
}
}
