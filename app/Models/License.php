<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class License extends Model
{
    /** @use HasFactory<\Database\Factories\LicenseFactory> */
    use HasFactory;

    protected $fillable = [
        'department_id',
        'name',
        'license_type_id',
        'code',
        'training_requirements',
        'license_approval_requirements'
    ];

    public function license_type()
    {
        return $this->belongsTo(LicenseType::class, 'license_type_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}
