<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    protected $table = "ShipmentTracking.dbo.Logs";
    protected $primaryKey = 'LogID';
    public $timestamps = false;

    protected $fillable = [
        'EmpID',
        'EmpName', 
        'Action',
        'BookingNumber',
        'CreatedAt'
    ];

    protected $casts = [
        'CreatedAt' => 'datetime'
    ];
}