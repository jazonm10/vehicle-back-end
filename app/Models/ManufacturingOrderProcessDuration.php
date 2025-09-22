<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderProcessDuration extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderProcessDurationFactory> */
    use HasFactory;

    protected $fillable = [
        'manufacturing_order_process_id',
        'manufacturing_order_process_status_id',
        'manufacturing_order_process_type_id',
        'start_time', 'end_time', 'remarks',
        'manage_user_start',
        'manage_user_stop'
    ];

    public function status()
    {
        return $this->hasOne('App\Models\ManufacturingOrderProcessStatus', 'id', 'manufacturing_order_process_status_id');
    }

    public function type()
    {
        return $this->hasOne('App\Models\ManufacturingOrderProcessType', 'id', 'manufacturing_order_process_type_id');
    }
}
