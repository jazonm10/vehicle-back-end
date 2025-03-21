<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrder extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderFactory> */
    use HasFactory;

    protected $fillable = [
        'mo_id',
        'pcn_number',
        'description',
        'location',
        'bom_item',
        'bom_revision_number',
        'order_quantity',
        'order_date'
    ];

    public function manufacturing_order_items()
    {
        return $this->hasMany('App\Models\ManufacturingOrderItem', 'manufacturing_order_id', 'id')
        ->with(['status', 'manage_user']);
    }
}
