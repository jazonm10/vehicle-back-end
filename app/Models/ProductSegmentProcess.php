<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSegmentProcess extends Model
{
    /** @use HasFactory<\Database\Factories\ProductSegmentProcessFactory> */
    use HasFactory;

    protected $fillable = [
        'product_segment_station_id',
        'name',
        'description',
        'is_quality',
        'cycle_time'
    ];

    public function sub_process()
    {
        return $this->hasMany('App\Models\ProductSegmentSubProcess', 'product_segment_process_id', 'id');
    }

    public function check_list()
    {
        return $this->hasMany('App\Models\ProductSegmentProcessCheckList', 'product_segment_process_id', 'id');
    }

    public function process_check_list()
    {
        return $this->hasMany('App\Models\ProductSegmentProcessCheckList', 'product_segment_process_id', 'id');
    }

    public function product_sub_process()
    {
        return $this->hasMany('App\Models\ProductSegmentSubProcess', 'product_segment_process_id', 'id');
    }

    protected static function booted()
    {

        static::deleting(function ($productSegmentProcess) {
            $productSegmentProcess->product_sub_process()->delete();
        });
    }
}
