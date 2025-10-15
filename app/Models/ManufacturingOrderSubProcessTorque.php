<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderSubProcessTorque extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderSubProcessTorqueFactory> */
    use HasFactory;

    protected $fillable = [
        'manufacturing_order_sub_process_id',
        'product_segment_sub_process_id',
        'torque_name',
        'min',
        'max',
        'value'
    ];
}
