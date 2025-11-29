<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetodeBayar extends Model

{
    use HasFactory;

    protected $table = 'metode_bayars';

    protected $fillable = [
        'metode_pembayaran',
        'tempat_bayar',
        'no_rekening',
        'url_logo',
    ];

    // // Relasi ke tabel Kredit (satu metode bisa dipakai oleh banyak kredit)
    // public function kredits()
    // {
    //     return $this->hasMany(Kredit::class, 'id_metode_bayar');
    // }
}