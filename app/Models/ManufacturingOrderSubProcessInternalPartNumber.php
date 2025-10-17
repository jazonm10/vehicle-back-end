<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderSubProcessInternalPartNumber extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderSubProcessInternalPartNumberFactory> */
    use HasFactory;

    protected $fillable = [
        'manufacturing_order_sub_process_id',
        'product_segment_sub_process_id',
        'ipn_number',
        'description',
        'is_used'
    ];
}
