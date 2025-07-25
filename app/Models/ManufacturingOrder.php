<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrder extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderFactory> */
    use HasFactory;

    protected $fillable = [
        'manufacturing_order_header_id',
        'serial_number',
        'manufacturing_order_status_id',
        'product_id',
        'product_name',
        'mo_id',
        'bom_item',
        'bom_revision_number',
        'product_ref_code',
        'product_ref_count'
    ];

    public function segment()
    {
        return $this->hasMany('App\Models\ManufacturingOrderSegment', 'manufacturing_order_id', 'id')->with(['status']);
    }

    public function segment_for_count()
    {
        return $this->hasMany('App\Models\ManufacturingOrderSegment', 'manufacturing_order_id', 'id')
        ->with(['status'])->withCount([
            'station as station_count',
            'station as station_pending' => function ($query) {
                $query->where('manufacturing_order_station_status_id', 1);
                $query->where('sequence_number', '!=', 1);
            },
            'station as station_abi' => function ($query) {
                $query->where('manufacturing_order_station_status_id', 2);
                $query->where('sequence_number', '!=', 1);
            },
            'station as station_done' => function ($query) {
                $query->where('manufacturing_order_station_status_id', 3);
                $query->where('sequence_number', '!=', 1);
            }
        ]);
    }

    public function status()
    {
        return $this->hasOne('App\Models\ManufacturingOrderStatus', 'id', 'manufacturing_order_status_id');
    }

    public function process_all()
    {
        return $this->hasMany('App\Models\ManufacturingOrderProcess', 'manufacturing_order_id', 'id');
    }

    public function process_done()
    {
        return $this->hasMany('App\Models\ManufacturingOrderProcess', 'manufacturing_order_id', 'id')
        ->where('manufacturing_order_process_status_id', 2);
    }

    // public function process_done()
    // {
    //     return $this->hasOne('App\Models\ManufacturingOrderProcess', 'manufacturing_order_id', 'id')
    //     ->where('manufacturing_order_process_status_id', 2)
    //     ->count();
    // }

    // public function percentage()
    // {
    //     if (!$this->process || $this->process_done == 0) {
    //         return 0;
    //     }

    //     return round(($this->process / $this->process_done) * 100, 2);
    // }
}
