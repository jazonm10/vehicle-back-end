<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitListItemStatus extends Model
{
    /** @use HasFactory<\Database\Factories\KitListItemStatusFactory> */
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'color'
    ];
}
