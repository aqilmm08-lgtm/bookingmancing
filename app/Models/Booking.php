<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'nama',
        'tanggal',
        'jam',
        'kolam_id',
        'user_id'
    ];

    public function kolam()
    {
        return $this->belongsTo(Kolam::class);
    }
}