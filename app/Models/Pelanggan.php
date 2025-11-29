<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggans';

    protected $fillable = [
        'nama_pelanggan',
        'email',
        'katakunci',
        'no_telp',
        'alamat1',
        'kota1',
        'kodepos1',
        'propinsi1',
        'alamat2',
        'kota2',
        'kodepos2',
        'propinsi2',
        'alamat3',
        'kota3',
        'kodepos3',
        'propinsi3',
        'foto',
    ];
}