<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreditApplication extends Model
{
    protected $fillable = [
        'id_user',
        'id_vehicle',
        'nik',
        'name',
        'birthdate',
        'address',
        'phone',
        'email',
        'job',
        'company_name',
        'salary',
        'dp',
        'installment_per_month',
        'tenor',
        'month_progress',
        'approved_by',
        'note',
        'start_date',
        'end_date',
        'status',
    ];

    // app/Models/Kredit.php
    public function pengiriman()
    {
        return $this->hasMany(Pengiriman::class, 'id_kredit');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user'); // atau 'customers_id', tergantung nama kolom foreign key-nya
    }
}
