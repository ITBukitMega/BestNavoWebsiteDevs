<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterLoginUser extends Model
{
    protected $table = "ListMasterLogin";
    protected $primaryKey = 'EmpID';
    public $incrementing = false;   // karena EmpID bukan auto increment
    public $timestamps = false;

    protected $fillable = [
        'EmpID', 'Password', 'Contributor', 'Admin', 'Viewer', 'EmpName', 'Driver', 'Module', 'ShipSite'
    ];
}
