<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ManufacturingOrderProcessCheckList extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderProcessCheckListFactory> */
    use HasFactory, InteractsWithMedia;

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('check-list')
            ->useDisk('dropbox');  // or rely on default disk
    }

    protected $fillable = [
        'manufacturing_order_id', 'manufacturing_order_station_id', 'manufacturing_order_process_id', 'manufacturing_order_process_check_list_status_id', 'check_items', 'remarks'
    ];


    public function status()
    {
        return $this->belongsTo('App\Models\ManufacturingOrderProcessCheckListStatus', 'manufacturing_order_process_check_list_status_id', 'id');
    }

    public function logs()
    {
        return $this->hasMany(ManufacturingOrderProcessCheckListLog::class, 'manufacturing_order_process_check_list_id')
        ->with(['status', 'media', 'user']);
    }
}
