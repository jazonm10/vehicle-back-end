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
        'is_build_america_buy_america'
    ];

    public function station()
    {
        return $this->hasOne('App\Models\ManufacturingOrderStation', 'id', 'manufacturing_order_station_id');
    }
}
