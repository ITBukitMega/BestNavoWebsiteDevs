<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverSuratJalan extends Model
{
    protected $table     = 'DriverSuratJalan';
    protected $primaryKey = 'id';
    public $timestamps   = false;

    protected $fillable = [
        'driver_emp_id',
        'driver_name',
        'nama_perusahaan',
        'no_polisi',
        'foto_path',
        'uploaded_at',
        'created_at',
        'updated_at',
    ];
}