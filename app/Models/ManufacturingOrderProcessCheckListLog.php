<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ManufacturingOrderProcessCheckListLog extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderProcessCheckListLogFactory> */
    use HasFactory, InteractsWithMedia;

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('check-list-log')
            ->useDisk('dropbox');  // or rely on default disk
    }

    protected $fillable = [
        'manufacturing_order_process_check_list_id', 'manufacturing_order_process_check_list_status_id','remarks', 'job', 'manage_user'
    ];

    public function status()
    {
        return $this->hasOne('App\Models\ManufacturingOrderProcessCheckListStatus', 'id', 'manufacturing_order_process_check_list_status_id', );
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'manage_user', 'id')
        ->with('profile');
    }
}
