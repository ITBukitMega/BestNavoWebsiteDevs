<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DirectSuratJalan extends Model
{
    protected $table      = 'DirectSuratJalan';
    protected $primaryKey = 'id';
    public    $timestamps = true;

    protected $fillable = [
        'token',
        'delivery_no',
        'foto_path',
        'latitude',
        'longitude',
        'lokasi_nama',
        'is_used',
        'uploaded_at',
        'expired_at',
    ];

    protected $casts = [
        'is_used'     => 'boolean',
        'uploaded_at' => 'datetime',
        'expired_at'  => 'datetime',
    ];
}