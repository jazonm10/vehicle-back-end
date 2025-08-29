<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KitItemSerialNumber extends Model
{
    /** @use HasFactory<\Database\Factories\KitItemSerialNumberFactory> */
    use HasFactory;

    protected $fillable = [
        'kit_list_item_id',
        'kit_list_item_serial_number_status_id',
        'kit_list_item_serial_number_type_id',
        'kit_list_part_serial_number',
        'is_scan',
    ];

    public function status()
    {
        return $this->hasOne('App\Models\KitItemSerialNumberStatus', 'id', 'kit_list_item_serial_number_status_id');
    }

    public function kit_list_item()
    {
        return $this->hasOne('App\Models\KitListItem', 'id', 'kit_list_item_id')->select('id', 'ipn', 'mo_id', 'description');
    }

    public function type()
    {
        return $this->hasOne('App\Models\KitItemSerialNumberType', 'id', 'kit_list_item_serial_number_type_id');
    }

    public function history()
    {
        return $this->hasMany('App\Models\KitItemSerialNumberLog', 'kit_list_item_serial_number_id', 'id')
        ->with(['status', 'manage_user']);
    }
}
