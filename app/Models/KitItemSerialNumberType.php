<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitItemSerialNumberType extends Model
{
    /** @use HasFactory<\Database\Factories\KitItemSerialNumberTypeFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description'
    ];
}
