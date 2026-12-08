<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VahicalDetail extends Model
{
    protected $table = 'vahicaldetail';
    public $timestamps = false;

    protected $primaryKey = 'BaseVehicleID';

    protected $fillable = [
        'BaseVehicleID',
        'YearID',
        'MakeName',
        'ModelName',
    ];
}
