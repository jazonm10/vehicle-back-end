<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreparationCost extends Model
{
    /** @use HasFactory<\Database\Factories\PreparationCostFactory> */
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'description',
        'cost',
        'date_added'
    ];
}
