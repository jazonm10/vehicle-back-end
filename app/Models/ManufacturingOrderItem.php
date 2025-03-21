<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderItem extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderItemFactory> */
    use HasFactory;

    protected $fillable = [
        'manufacturing_order_id',
        'manufacturing_order_item_type_id',
        'manufacturing_order_item_status_id',
        'mo_id',
        'item_number',
        'group',
        'ipn',
        'description',
        'type',
        'manufacturing',
        'manufacturing_product_code',
        'source_location',
        'stock',
        'unit_quantity',
        'mo_quantity',
        'wip_quantity',
        'pick_quantity',
        'short_quantity',
        'unit',
        'invoice_number',
        'kitted',
        'individual_kitting',
        'track',
        'rack',
        'comment'
    ];

    public function status()
    {
        return $this->hasOne('App\Models\ManufacturingOrderItemStatus', 'id', 'manufacturing_order_item_status_id');
    }
    
    public function type()
    {
        return $this->hasOne('App\Models\ManufacturingOrderItemType', 'id', 'manufacturing_order_item_type_id');
    }

    public function history()
    {
        return $this->hasMany('App\Models\ManufacturingOrderItemLog', 'manufacturing_order_item_id', 'id')
        ->with(['status', 'manage_user']);
    }
}
