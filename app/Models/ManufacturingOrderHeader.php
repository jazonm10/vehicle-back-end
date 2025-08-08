<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderHeader extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderHeaderFactory> */
    use HasFactory;

    protected $fillable = [
        'kit_list_id',
        'manufacturing_order_header_status_id',
        'ref_number',
        'ref_number_count',
        'product_id',
        'product_name',
        'mo_id',
        'bom_item',
        'bom_revision_number',
        'is_build_america_buy_america'
    ];

    public function manufacturing_order()
    {
        return $this->hasMany('App\Models\ManufacturingOrder', 'manufacturing_order_header_id', 'id')
        ->with([
            // 'segment_for_count',
            'status'
        ])->withCount([
            'segment_for_count as segment_count',
            'segment_for_count as segment_pending' => function ($query) {
                $query->where('manufacturing_order_segment_status_id', 1);
            },
            'segment_for_count as segment_done' => function ($query) {
                $query->where('manufacturing_order_segment_status_id', 2);
            }
        ]);
    }

    public function manufacturing_order_done()
    {
        return $this->hasMany('App\Models\ManufacturingOrder', 'manufacturing_order_header_id', 'id')
        ->where('manufacturing_order_status_id', 2);
    }

    public function status()
    {
        return $this->hasOne('App\Models\ManufacturingOrderHeaderStatus', 'id', 'manufacturing_order_header_status_id');
    }

    public function process_done()
    {
        return $this->hasMany('App\Models\ManufacturingOrder', 'manufacturing_order_id', 'id')
        ->where('manufacturing_order_process_status_id', 2);
    }

}
