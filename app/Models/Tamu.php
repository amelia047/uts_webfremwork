<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    protected $fillable = ['nama', 'instansi', 'tanggal_kunjungan', 'keperluan', 'nomor_kontak'];
}