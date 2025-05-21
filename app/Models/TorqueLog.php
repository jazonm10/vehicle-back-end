<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TorqueLog extends Model
{
    /** @use HasFactory<\Database\Factories\TorqueLogFactory> */
    use HasFactory;

    protected $fillable = [
        'torque_tools_id',
        'remarks',
        'manage_user'
    ];
}
