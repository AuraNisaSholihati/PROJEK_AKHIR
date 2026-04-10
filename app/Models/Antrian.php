<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    protected $table = 'antrians';

    protected $fillable = [
        'id_admin',
        'id_warga',
        'no_antrian',
        'status',
        'tanggal'
    ];

    public function warga()
    {
        return $this->belongsTo(Warga::class,'id_warga');
    }
}