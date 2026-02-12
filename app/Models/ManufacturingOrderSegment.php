<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderSegment extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderSegmentFactory> */
    use HasFactory;

    protected $fillable = [
        'sequence_number',
        'manufacturing_order_id',
        'manufacturing_order_segment_status_id',
        'name',
        'is_build_america_buy_america',
        'is_traveler'
    ];

    public function station()
    {
        return $this->hasMany('App\Models\ManufacturingOrderStation', 'manufacturing_order_segment_id', 'id')->with(['status']);
    }

    public function status()
    {
        return $this->hasOne('App\Models\ManufacturingOrderSegmentStatus', 'id', 'manufacturing_order_segment_status_id');
    }
}
