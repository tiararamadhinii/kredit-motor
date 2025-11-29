<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanKredit extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_kredits';

    protected $fillable = [
        'tgl_pengajuan_kredit',
        'id_pelanggan',
        'id_motor',
        'harga_cash',
        'dp',
        'id_jenis_cicilan',
        'harga_kredit',
        'id_asuransi',
        'biaya_asuransi_perbulan',
        'url_kk',
        'url_ktp',
        'url_npwp',
        'url_slip_gaji',
        'url_foto',
        'status_pengajuan',
        'keterangan_status_pengajuan',
    ];

    // // Relasi ke Pelanggan
    // public function pelanggan()
    // {
    //     return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    // }

    // // Relasi ke Motor (Vehicle)
    // public function motor()
    // {
    //     return $this->belongsTo(Vehicle::class, 'id_motor');
    // }

    // // Relasi ke Jenis Cicilan
    // public function jenisCicilan()
    // {
    //     return $this->belongsTo(JenisCicilan::class, 'id_jenis_cicilan');
    // }

    // // Relasi ke Asuransi
    // public function asuransi()
    // {
    //     return $this->belongsTo(Asuransi::class, 'id_asuransi');
    // }
}