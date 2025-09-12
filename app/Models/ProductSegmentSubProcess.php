<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSegmentSubProcess extends Model
{
    /** @use HasFactory<\Database\Factories\ProductSegmentSubProcessFactory> */
    use HasFactory;


    protected $fillable = [
        'product_segment_process_id',
        'name',
        'description',
        'is_serial',
        'is_active',
        'is_kit_list',
        'is_torque',
        'serial_quantity',
        'ipn_number',
        'is_chemical'
    ];
}
