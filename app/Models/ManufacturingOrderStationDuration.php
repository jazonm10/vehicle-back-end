<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderStationDuration extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderStationDurationFactory> */
    use HasFactory;

    protected $fillable = [
        'manufacturing_order_station_id',
        'manufacturing_order_station_status_id',
        'serial_number',
        'start_time', 'end_time', 'remarks'
    ];

    public function status()
    {
        return $this->hasOne('App\Models\ManufacturingOrderStationStatus', 'id', 'manufacturing_order_station_status_id');
    }
}
