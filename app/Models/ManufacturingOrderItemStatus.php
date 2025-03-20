<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderItemStatus extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderItemStatusFactory> */
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'color'
    ];
}
