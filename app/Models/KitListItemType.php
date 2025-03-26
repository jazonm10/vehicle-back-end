<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitListItemType extends Model
{
    /** @use HasFactory<\Database\Factories\KitListItemTypeFactory> */
    use HasFactory;

    protected $fillable = [
        'name', 'description'
    ];
}
