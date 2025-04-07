<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitListItem extends Model
{
    /** @use HasFactory<\Database\Factories\KitListItemFactory> */
    use HasFactory;

    protected $fillable = [
        'kit_list_id',
        'kit_list_item_type_id',
        'kit_list_item_status_id',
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
        'short_quantity',
        'pick_quantity',
        
        'kit_quatity',
        'received_quantity',
        'used_quantity',
        'reject_quantity',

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
        return $this->hasOne('App\Models\KitListItemStatus', 'id', 'kit_list_item_status_id');
    }
    
    public function type()
    {
        return $this->hasOne('App\Models\KitListItemType', 'id', 'kit_list_item_type_id');
    }

    public function serial()
    {
        return $this->hasMany('App\Models\KitItemSerialNumber', 'kit_list_item_id', 'id')
        ->with(['status', 'history']);
    }

    public function history()
    {
        return $this->hasMany('App\Models\KitListItemLog', 'kit_list_item_id', 'id')
        ->with(['status', 'manage_user']);
    }
}
