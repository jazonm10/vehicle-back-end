<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductItems extends Model
{
    /** @use HasFactory<\Database\Factories\ProductItemsFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'bom_item',
        'product_code'
    ];
}
