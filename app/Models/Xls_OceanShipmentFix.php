<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Xls_OceanShipmentFix extends Model
{
    public $table = 'Xls_OceanShipment';

    public $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'booking_number',
        'po_date',
        'po_number',
        'supplier_name',
        'ocean_line',
        'lot_month',
        'lot_intake',
        'grade',
        'product_description',
        'product_quantity',
        'site',
        'promised_eta',
        'promised_etd',
        'for',
        'ata',
        'atd',
        'sppbdate',
        'MR_Date',
        'status_BM',
        'team_names',
        'note',
        'price',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'booking_number' => 'string',
        'po_date' => 'date',
        'promised_eta' => 'date',
        'promised_etd' => 'date',
        'ata' => 'date',
        'atd' => 'date',
        'sppbdate' => 'date',
        'price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}