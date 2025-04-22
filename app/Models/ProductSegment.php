<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSegment extends Model
{
    /** @use HasFactory<\Database\Factories\ProductSegmentFactory> */
    use HasFactory;

    protected $fillable = [
        'product_id',
        'name',
        'description',
        'is_serial',
        'is_active',
        'format'
    ];

    public function process()
    {
        return $this->hasMany('App\Models\ProductSegmentProcess', 'product_segment_id', 'id');
    }
}
