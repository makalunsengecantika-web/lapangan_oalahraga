<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    protected $table = 'lapangans';

    protected $fillable = [
        'nama_lapangan', 'jenis_olahraga', 'jenis_permukaan',
        'panjang', 'lebar', 'status_fisik', 'keterangan',
    ];

    public const PERMUKAAN = ['Rumput Sintetis', 'Rumput Alami', 'Vinyl', 'Parket', 'Semen', 'Karpet'];
    public const STATUS    = ['Baik', 'Perlu Perbaikan', 'Rusak', 'Dalam Perawatan'];
}