<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderProcessCheckList extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderProcessCheckListFactory> */
    use HasFactory;

    protected $fillable = [
        'manufacturing_order_id', 'manufacturing_order_station_id', 'manufacturing_order_process_id', 'manufacturing_order_process_check_list_status_id', 'check_items', 'remarks'
    ];

    public function manufacturing_order_process_check_list_status()
    {
        return $this->belongsTo('App\Models\ManufacturingOrderProcessCheckListStatus', 'manufacturing_order_process_check_list_status_id', 'id');
    }
}
