<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitList extends Model
{
    /** @use HasFactory<\Database\Factories\KitListFactory> */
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
        return $this->hasMany('App\Models\KitListItem', 'kit_list_id', 'id')
        ->with(['status', 'history']);
    }
}
