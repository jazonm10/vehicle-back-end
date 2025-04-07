<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitItemSerialNumberLog extends Model
{
    /** @use HasFactory<\Database\Factories\KitItemSerialNumberLogFactory> */
    use HasFactory;

    protected $fillable = [
        'kit_list_item_serial_number_id',
        'kit_list_item_serial_number_status_id',
        'remarks',
        'job',
        'manage_user'
    ];

    public function status()
    {
        return $this->hasOne('App\Models\KitItemSerialNumberStatus', 'id', 'kit_list_item_serial_number_status_id');
    }

    public function manage_user()
    {
        return $this->hasOne('App\Models\User', 'id', 'manage_user')
        ->with('profile');
    }
}
