<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrderSerial extends Model
{
    /** @use HasFactory<\Database\Factories\ManufacturingOrderSerialFactory> */
    use HasFactory;

    protected $fillable = [
        'manufacturing_order_process_id',
        'serial_number'
    ];
}
