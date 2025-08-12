<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitList extends Model
{
    /** @use HasFactory<\Database\Factories\KitListFactory> */
    use HasFactory;

    protected $fillable = [
        'kit_list_type_id',
        'kit_list_status_id',
        'mo_id',
        'pcn_number',
        'description',
        'location',
        'bom_item',
        'bom_revision_number',
        'order_quantity',
        'order_date',
        'is_build_america_buy_america'
    ];

    public function kit_list_items()
    {
        return $this->hasMany('App\Models\KitListItem', 'kit_list_id', 'id')
        ->with(['serial', 'status', 'history']);
    }

    public function status()
    {
        return $this->hasOne('App\Models\KitListStatus', 'id', 'kit_list_status_id');
    }
}
