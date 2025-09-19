<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderProcessCheckListStatus extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderProcessCheckListStatusFactory> */
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'color'
    ];
}
