<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSegmentProcess extends Model
{
    /** @use HasFactory<\Database\Factories\ProductSegmentProcessFactory> */
    use HasFactory;

    protected $fillable = [
        'product_segment_station_id',
        'name',
        'description',
        'is_serial',
        'is_active',
        'is_kit_list',
        'serial_quantity',
        'ipn_number'
    ];
}
