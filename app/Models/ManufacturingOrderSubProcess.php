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
        'serial_quantity',
        'serial_count',
        'is_kit_list',
        'sub_assembly_serial',
        'description',
        'ipn_number',
        'is_serial',
        'is_torque',
        'invoice_serial_number',
        'harness_serial_number',
        'is_chemical',
        'chemical_name',
        'chemical_expiration',
    ];

    public function internal_part_number()
    {
        return $this->hasMany('App\Models\ManufacturingOrderSubProcessInternalPartNumber', 'manufacturing_order_sub_process_id', 'id');
    }

    public function torque()
    {
        return $this->hasMany('App\Models\ManufacturingOrderSubProcessTorque', 'manufacturing_order_sub_process_id', 'id');
    }

    public function manufacture_order_sub_process_internal_part_number()
    {
        return $this->hasMany('App\Models\ManufacturingOrderSubProcessInternalPartNumber', 'manufacturing_order_sub_process_id', 'id');
    }

    public function manufacture_order_sub_process_torque()
    {
        return $this->hasMany('App\Models\ManufacturingOrderSubProcessTorque', 'manufacturing_order_sub_process_id', 'id');
    }

    public function serial()
    {
        return $this->hasMany('App\Models\ManufacturingOrderSerial', 'manufacturing_order_sub_process_id', 'id');
    }
}
