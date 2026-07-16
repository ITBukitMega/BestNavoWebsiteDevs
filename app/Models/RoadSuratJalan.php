<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoadSuratJalan extends Model
{
    protected $table = 'DirectDeliveryOrder';
    protected $primaryKey = 'id';

    protected $fillable = [
        'token',
        'nama_supir',
        'po_number',
        'delivery_date',
        'no_polisi',
        'pengirim',
        'site',
        'pt_tujuan',
        'no_sj',
        'created_by_emp_id',
        'created_by_name',
        'foto_path',
        'uploaded_at',
        'is_used',
        'expired_at',
        'created_at',
        'updated_at',
        'latitude',
        'longitude',
        'lokasi_nama',
    ];

    protected $casts = [
        'is_used'     => 'boolean',
        'uploaded_at' => 'datetime',
        'expired_at'  => 'datetime',
    ];
}