<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    protected $table = 'tamu';

    protected $fillable = ['nama', 'nomor_kamar', 'tanggal_cekin', 
    'tanggal_cekout', 'status_pembayaran'];
}
