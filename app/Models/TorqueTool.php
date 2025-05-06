<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TorqueTool extends Model
{
    /** @use HasFactory<\Database\Factories\TorqueToolFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'min',
        'max'
    ];
}
