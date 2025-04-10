<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionSegment extends Model
{
    /** @use HasFactory<\Database\Factories\ProductionSegmentFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'descripion'
    ];

    public function process()
    {
        return $this->hasMany('App\Models\ProductionSegmentProcess', 'production_segment_id', 'id');
    }
}
