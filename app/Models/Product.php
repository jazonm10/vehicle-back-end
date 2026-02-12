<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory, InteractsWithMedia;

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('product-traveler-template')
            ->useDisk('dropbox');  // or rely on default disk
    }

    protected $fillable = [
        'product_item_id',
        'product_status_id',
        'bom_item',
        'description',
        'bom_revision_number',
        'product_code',
        'is_build_america_buy_america'
    ];

    public function product_item()
    {
        return $this->belongsTo('App\Models\ProductItems', 'product_item_id', 'id');
    }

    public function segment()
    {
        return $this->hasMany('App\Models\ProductSegment', 'product_id', 'id');
    }


    public function product_segment()
    {
        return $this->hasMany('App\Models\ProductSegment', 'product_id', 'id')
        ->with(['product_station']);
    }

    public function status()
    {
        return $this->hasOne('App\Models\ProductStatus', 'id', 'product_status_id');
    }

    protected static function booted()
    {
        static::deleting(function ($product) {
            foreach ($product->product_segment as $segment) {
                foreach ($segment->product_station as $station) {
                    foreach ($station->product_process as $process) {
                        foreach ($process->product_sub_process as $sub_process) {
                            $sub_process->product_sub_process()->delete();
                            $sub_process->product_segment_sub_process_internal_part_numbers()->delete();
                        }
                        $process->product_sub_process()->delete();
                        $process->process_check_list()->delete();
                    }
                    $station->product_process()->delete();
                }
                $segment->product_station()->delete();
            }
            $product->product_segment()->delete();
        });
    }
}
