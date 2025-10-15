<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSegmentSubProcessTorque extends Model
{
    /** @use HasFactory<\Database\Factories\ProductSegmentSubProcessTorqueFactory> */
    use HasFactory;

    protected $fillable = [
        'product_segment_sub_process_id',
        'torque_name',
        'min',
        'max'
    ];

    public function productSegmentSubProcess()
    {
        return $this->belongsTo(ProductSegmentSubProcess::class);
    }
}
