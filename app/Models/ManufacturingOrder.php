<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrder extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderFactory> */
    use HasFactory;

    protected $fillable = [
        'serial_number',
        'manufacturing_order_status_id',
        'product_id',
        'product_name',
        'mo_id',
        'bom_item',
        'bom_revision_number',
        'product_ref_code',
        'product_ref_count'
    ];

    public function segment()
    {
        return $this->hasMany('App\Models\ManufacturingOrderSegment', 'manufacturing_order_id', 'id');
    }
}
