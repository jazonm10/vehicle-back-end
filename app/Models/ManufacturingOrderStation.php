<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderStation extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderStationFactory> */
    use HasFactory;

    protected $fillable = [
        'manufacturing_order_id',
        'manufacturing_order_segment_id',
        'manufacturing_order_segment_sequence_number',
        'manufacturing_order_station_status_id',
        'sequence_number',
        'name',
        'product_station_id',
        'product_ref_code',
        'product_ref_count',
        'is_serial',
        'mo_id',
        'serial_number',
        'top_level_serial_number',
        'assign_process_id',
        'work_number',
        'is_build_america_buy_america',
        'license_id'
    ];

    public function segment()
    {
        return $this->belongsTo('App\Models\ManufacturingOrderSegment', 'manufacturing_order_segment_id');
    }

    public function product_station()
    {
        return $this->belongsTo('App\Models\ProductSegmentStation', 'product_station_id')
        ->with(['media']);
    }

    public function process_list()
    {
        return $this->hasMany('App\Models\ManufacturingOrderProcess', 'manufacturing_order_station_id', 'id')
        ->whereIn('manufacturing_order_process_status_id', [1, 2, 4, 5]);
    }

    public function process()
    {
        return $this->hasMany('App\Models\ManufacturingOrderProcess', 'manufacturing_order_station_id', 'id')
        ->with(['status', 'duration', 'sub_process', 'check_list']);
    }

    public function duration()
    {
        return $this->hasMany('App\Models\ManufacturingOrderStationDuration', 'manufacturing_order_station_id', 'id')
        ->with(['status']);
    }

    public function license()
    {
        return $this->belongsTo('App\Models\License', 'license_id');
    }

    public function status()
    {
        return $this->hasOne('App\Models\ManufacturingOrderStationStatus', 'id', 'manufacturing_order_station_status_id');
    }
}
