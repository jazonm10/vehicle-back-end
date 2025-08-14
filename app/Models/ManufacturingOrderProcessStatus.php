<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderProcessStatus extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderProcessStatusFactory> */
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'color'
    ];
}
