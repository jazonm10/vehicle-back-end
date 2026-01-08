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
        'product_id',
        'product_name',
        'license_id',
        'license_type',
        'license_code',
        'license_count',
        'license_no',
        'approved',
        'approved_date',
        'expiry_date',
        'is_active'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class)
        ->with(['department', 'user']);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function license()
    {
        return $this->belongsTo(License::class, 'license_id')
        ->with(['license_type']);
    }

    public function logs()
    {
        return $this->hasMany(EmployeeLicenseLog::class, 'employee_license_id')
        ->with(['status']);
    }
}
