<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingTransaction extends Model
{
    use HasFactory;

    // Mengizinkan semua kolom diisi kecuali ID (ID otomatis)
    protected $guarded = ['id'];
}