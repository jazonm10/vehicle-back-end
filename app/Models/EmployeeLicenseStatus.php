<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLicenseStatus extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeLicenseStatusFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'color'
    ];
}
