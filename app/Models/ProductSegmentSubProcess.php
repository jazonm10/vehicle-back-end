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
        'sub_assembly_serial',
        'is_torque',
        'serial_quantity',
        'ipn_number',
        'is_chemical'
    ];

    public function product_segment_sub_process_torques()
    {
        return $this->hasMany('App\Models\ProductSegmentSubProcessTorque', 'product_segment_sub_process_id', 'id');
        // return $this->hasMany(ProductSegmentSubProcessTorque::class);
    }

    public function product_segment_sub_process_internal_part_numbers()
    {
        return $this->hasMany('App\Models\ProductSegmentSubProcessInternalPartNumber', 'product_segment_sub_process_id', 'id');
        // return $this->hasMany(ProductSegmentSubProcessInternalPartNumber::class);
    }

    protected static function booted()
    {

        static::deleting(function ($productSegmentSubProcess) {
            $productSegmentSubProcess->product_segment_sub_process_torques()->delete();
            $productSegmentSubProcess->product_segment_sub_process_internal_part_numbers()->delete();
        });
    }
}
