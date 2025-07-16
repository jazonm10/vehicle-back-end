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
        'ipn_number',
        'is_kit_list',
        'serial_quantity',
        'serial_count'
    ];

    public function serial()
    {
        return $this->hasMany('App\Models\ManufacturingOrderSerial', 'manufacturing_order_process_id', 'id');
    }

    public function station()
    {
        return $this->belongsTo('App\Models\ManufacturingOrderStation', 'manufacturing_order_station_id', 'id');
    }
}
