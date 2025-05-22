<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class TorqueRecord extends Model implements AuditableContract
{
    /** @use HasFactory<\Database\Factories\TorqueRecordFactory> */
    use HasFactory;
    use Auditable;

    protected $fillable = [
        'torque_id',
        'torque_name',
        'min', 'max',
        'remarks'
    ];

    public function torque_tool()
    {
        return $this->hasOne('App\Models\TorqueTool', 'id', 'torque_id');
    }

    public function items()
    {
        return $this->hasMany('App\Models\TorqueRecordItem', 'torque_record_id', 'id');
    }
}
