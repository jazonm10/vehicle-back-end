<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderItemType extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderItemTypeFactory> */
    use HasFactory;

    protected $fillable = [
        'name', 'description'
    ];
}
