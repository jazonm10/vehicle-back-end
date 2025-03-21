<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderItemLog extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderItemLogFactory> */
    use HasFactory;

    protected $fillable = [
        'manufacturing_order_item_id', 'manufacturing_order_item_status_id', 'remarks',
        'job', 'manage_user'
    ];

    public function status()
    {
        return $this->hasOne('App\Models\ManufacturingOrderItemStatus', 'id', 'manufacturing_order_status_id');
    }

    public function manage_user()
    {
        return $this->hasOne('App\Models\User', 'id', 'manage_user')
        ->with('profile');
    }
}
