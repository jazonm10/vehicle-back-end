<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionSegmentProcessItem extends Model
{
    /** @use HasFactory<\Database\Factories\ProductionSegmentProcessItemFactory> */
    use HasFactory;

    protected $fillable = [
        'production_segment_process_id',
        'name',
        'descripion'
    ];
}
