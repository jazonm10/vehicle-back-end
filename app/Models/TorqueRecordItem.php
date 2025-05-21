<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TorqueRecordItem extends Model
{
    /** @use HasFactory<\Database\Factories\TorqueRecordItemFactory> */
    use HasFactory;

    protected $fillable = [
        'torque_record_id',
        'min',
        'max',
        'value'
    ];
}
