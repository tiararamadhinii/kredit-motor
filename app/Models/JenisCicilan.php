<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisCicilan extends Model
{
    use HasFactory;

    protected $table = 'jenis_cicilans';

    protected $fillable = [
        'lama_cicilan',
        'margin_kredit',
    ];
}