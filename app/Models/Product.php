<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'bom_item',
        'description',
        'bom_revision_number',
        'product_code',
        'is_build_america_buy_america'
    ];

    public function segment()
    {
        return $this->hasMany('App\Models\ProductSegment', 'product_id', 'id');
    }


    public function product_segment()
    {
        return $this->hasMany('App\Models\ProductSegment', 'product_id', 'id')
        ->with(['product_station']);
    }
}
