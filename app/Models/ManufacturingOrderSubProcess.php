<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderSubProcess extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderSubProcessFactory> */
    use HasFactory;

    protected $fillable = [
        'manufacturing_order_id',
        'manufacturing_order_station_id',
        'manufacturing_order_process_id',
        'manufacturing_order_process_status_id',
        'name',
        'ipn_number',
        'serial_quantity',
        'serial_count',
        'is_kit_list',
        'is_serial',
        'is_torque',
        'invoice_serial_number',
        'harness_serial_number',
        'machine_tool_torque_range',
        'machine_tool_torque_name',
        'machine_tool_torque_value',
        'is_chemical',
        'chemical_name',
        'chemical_expiration',
    ];

    public function serial()
    {
        return $this->hasMany('App\Models\ManufacturingOrderSerial', 'manufacturing_order_sub_process_id', 'id');
    }
}
