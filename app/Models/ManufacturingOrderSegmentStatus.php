<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderSegmentStatus extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderSegmentStatusFactory> */
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'color'
    ];
}
