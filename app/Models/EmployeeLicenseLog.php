<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLicenseLog extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeLicenseLogFactory> */
    use HasFactory;

    protected $fillable = [
        'employee_license_id',
        'employee_license_status_id',
        'approved_date',
        'renew_date',
        'expiry_date',
        'remarks'
    ];

    public function status()
    {
        return $this->hasOne(EmployeeLicenseStatus::class, 'id', 'employee_license_status_id');
    }
}
