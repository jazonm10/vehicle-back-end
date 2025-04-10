<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionSegmentProcess extends Model
{
    /** @use HasFactory<\Database\Factories\ProductionSegmentProcessFactory> */
    use HasFactory;

    protected $fillable = [
        'production_segment_id',
        'name',
        'descripion'
    ];
}
