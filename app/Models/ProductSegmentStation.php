<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ProductSegmentStation extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\ProductSegmentStationFactory> */
    use HasFactory, InteractsWithMedia;

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('product-template')
            ->useDisk('dropbox');  // or rely on default disk
    }

    protected $fillable = [
        'sequence_number',
        'product_segment_id',
        'name',
        'product_code',
        'description',
        'is_serial',
        'license_id',
        'cycle_time'
    ];

    public function process()
    {
        return $this->hasMany('App\Models\ProductSegmentProcess', 'product_segment_station_id', 'id')
        ->with(['sub_process']);
    }

    public function license()
    {
        return $this->belongsTo('App\Models\License', 'license_id');
    }

    public function product_process()
    {
        return $this->hasMany('App\Models\ProductSegmentProcess', 'product_segment_station_id', 'id')
        ->with(['product_sub_process']);
    }

    protected static function booted()
    {
        static::deleting(function ($productSegmentStation) {
            foreach ($productSegmentStation->product_process as $process) {
                $process->product_sub_process()->delete();
            }
            $productSegmentStation->product_process()->delete();
        });
    }


}
