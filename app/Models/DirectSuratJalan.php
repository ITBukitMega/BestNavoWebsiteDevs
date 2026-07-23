<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DirectSuratJalan extends Model
{
    protected $table      = 'BMDeliveryOrder';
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
        'delivery_date',
        'sono',
        'customer',
        'item',
        'qty',
        'ship_shite',
        'angkutan',
        'driver',
    ];

    protected $casts = [
        'is_used'     => 'boolean',
        'uploaded_at' => 'datetime',
        'expired_at'  => 'datetime',
    ];
}
