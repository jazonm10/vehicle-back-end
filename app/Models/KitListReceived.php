<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitListReceived extends Model
{
    /** @use HasFactory<\Database\Factories\KitListReceivedFactory> */
    use HasFactory;

    protected $fillable = [
        'kit_list_id',
        'kit_list_received_status_id',
        'received_date',
        'received_by',
    ];

    public function kitList()
    {
        return $this->belongsTo(KitList::class);
    }

    public function status()
    {
        return $this->belongsTo(KitListReceivedStatus::class, 'kit_list_received_status_id');
    }

    public function items()
    {
        return $this->hasMany(KitListReceivedItem::class)
        ->with(['kit_list_item', 'status']);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
