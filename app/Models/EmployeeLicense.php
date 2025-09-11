<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLicense extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeLicenseFactory> */
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'license_id',
        'is_active'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function license()
    {
        return $this->belongsTo(License::class, 'license_id')
        ->with(['license_type']);
    }
}
