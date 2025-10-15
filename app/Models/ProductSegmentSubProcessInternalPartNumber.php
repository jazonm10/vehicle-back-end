<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSegmentSubProcessInternalPartNumber extends Model
{
    /** @use HasFactory<\Database\Factories\ProductSegmentSubProcessInternalPartNumberFactory> */
    use HasFactory;

    protected $fillable = [
        'product_segment_sub_process_id',
        'ipn_number',
        'description'
    ];

    public function productSegmentSubProcess()
    {
        return $this->belongsTo(ProductSegmentSubProcess::class);
    }
}
