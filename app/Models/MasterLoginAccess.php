<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterLoginAccess extends Model
{
    protected $table = "HRIS.dbo.MasterLogin";
    protected $primaryKey = 'EmpID';
    public $incrementing = false;   // karena EmpID bukan auto increment
    public $timestamps = false;

    protected $fillable = [
        'EmpID', 'Password', 'Contributor', 'Admin', 'Viewer', 'Used'
    ];
}
