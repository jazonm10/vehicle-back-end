<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitListReceivedItem extends Model
{
    /** @use HasFactory<\Database\Factories\KitListReceivedItemFactory> */
    use HasFactory;

    protected $fillable = [
        'kit_list_received_id',
        'kit_list_item_id',
        'kit_list_received_item_status_id',
        'actual_quantity',
        'short_quantity',
        'received_quantity',
        'used_quantity',
        'comment'
    ];

    public function kit_list_received()
    {
        return $this->belongsTo(KitListReceived::class);
    }

    public function status()
    {
        return $this->belongsTo(KitListReceivedItemStatus::class, 'kit_list_received_item_status_id');
    }

    public function kit_list_item()
    {
        return $this->belongsTo(KitListItem::class);
    }
}
