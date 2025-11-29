<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kredit extends Model
{
    use HasFactory;

    protected $table = 'kredits';

    protected $fillable = [
        'id_pengajuan_kredit',
        'id_metode_bayar',
        'tgl_mulai_kredit',
        'tgl_selesai_kredit',
        'sisa_kredit',
        'status_kredit',
        'keterangan_status_kredit',
    ];

    // // Relasi ke PengajuanKredit
    // public function pengajuanKredit()
    // {
    //     return $this->belongsTo(PengajuanKredit::class, 'id_pengajuan_kredit');
    // }

    // // Relasi ke MetodeBayar
    // public function metodeBayar()
    // {
    //     return $this->belongsTo(MetodeBayar::class, 'id_metode_bayar');
    // }

    // // Relasi ke Angsuran
    // public function angsurans()
    // {
    //     return $this->hasMany(Angsuran::class, 'id_kredit');
    // }
}