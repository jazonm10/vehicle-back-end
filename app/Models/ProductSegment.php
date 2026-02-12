<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSegment extends Model
{
    /** @use HasFactory<\Database\Factories\ProductSegmentFactory> */
    use HasFactory;

    protected $fillable = [
        'sequence_number',
        'product_id',
        'name',
        'description',
        'is_serial',
        'is_active',
        'is_any',
        'product_code',
        'order_by_id',
        'is_traveler'
    ];

    public function station()
    {
        return $this->hasMany('App\Models\ProductSegmentStation', 'product_segment_id', 'id');
    }

    public function product_station()
    {
        return $this->hasMany('App\Models\ProductSegmentStation', 'product_segment_id', 'id')
        ->with(['product_process']);
    }

    protected static function booted()
    {

        static::deleting(function ($productSegment) {
            foreach ($productSegment->product_station as $station) {
                foreach ($station->product_process as $process) {
                    $process->product_sub_process()->delete();
                }
                $station->product_process()->delete();
            }
            $productSegment->product_station()->delete();
        });
    }
}
