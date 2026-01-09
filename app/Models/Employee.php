<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'employee_id_no',
        'department_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class)
        ->with(['profile']);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function licenses()
    {
        return $this->hasMany(EmployeeLicense::class)
        ->with(['license', 'logs']);
    }

}
