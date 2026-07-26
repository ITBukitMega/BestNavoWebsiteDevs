<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListDOValidated extends Model
{
    protected $table     = 'ListDOValidated';
    public $incrementing = false;
    public $timestamps   = false;

    protected $fillable = [
        'DELIVERYNO'
      ,'DELIVERYDATE'
      ,'SONO'
      ,'POCUSTBM'
      ,'SHIPMENTDATE'
      ,'SALESCODE'
      ,'SALESSITE'
      ,'SHIPCODE'
      ,'ANGKUTAN'
      ,'SHIPSITE'
      ,'CUSTOMER'
      ,'ITMCODE'
      ,'ITEM'
      ,'ITEMDESC'
      ,'QTY'
      ,'QTYZAK'
      ,'STATUS'
      ,'DRIVER'
      ,'PLATNO'
      ,'ADMINWRH'
      ,'SHIPTOADDRESS'
    ];
}
