<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderProcess extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderProcessFactory> */
    use HasFactory;

    protected $fillable = [
        'manufacturing_order_id',
        'manufacturing_order_station_id',
        'manufacturing_order_process_status_id',
        'name',
        'is_build_america_buy_america',
        'operator_completed',
        'is_quality',
        'quality_validated',
        'cycle_time',
        'is_hold'
    ];

    public function status()
    {
        return $this->hasOne('App\Models\ManufacturingOrderProcessStatus', 'id', 'manufacturing_order_process_status_id');
    }

    public function station()
    {
        return $this->hasOne('App\Models\ManufacturingOrderStation', 'id', 'manufacturing_order_station_id')
        ->withCount(['process_list']);
    }

    public function duration()
    {
        return $this->hasMany('App\Models\ManufacturingOrderProcessDuration', 'manufacturing_order_process_id', 'id')
        ->with(['status', 'type', 'start_by', 'stop_by']);
    }


    public function sub_process()
    {
        return $this->hasMany('App\Models\ManufacturingOrderSubProcess', 'manufacturing_order_process_id', 'id')
        ->with(['serial', 'torque', 'internal_part_number']);
    }

    public function check_list()
    {
        return $this->hasMany('App\Models\ManufacturingOrderProcessCheckList', 'manufacturing_order_process_id', 'id')
        ->with(['status']);
    }

}
