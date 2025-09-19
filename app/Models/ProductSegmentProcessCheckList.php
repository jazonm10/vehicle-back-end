<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSegmentProcessCheckList extends Model
{
    /** @use HasFactory<\Database\Factories\ProductSegmentProcessCheckListFactory> */
    use HasFactory;

    protected $fillable = [
        'product_segment_process_id',
        'check_items'
    ];
}
