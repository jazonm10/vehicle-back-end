<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Laravel\Sanctum\HasApiTokens;

use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $guard_name = 'api';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'employee_id',
        'job_title',
        'rfid_no'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function settings()
    {
        return $this->hasOne('App\Models\UserSetting', 'user_id', 'id');
    }

    public function profile()
    {
        return $this->hasOne('App\Models\Profile', 'user_id', 'id')
        ->with(['media']);
    }

    public function employee()
    {
        return $this->hasOne('App\Models\Employee', 'user_id', 'id')
        ->with(['licenses']);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public static function default_permission () {

        $user = ['menu user', 'create user', 'edit user', 'view user', 'manage user password', 'manage user permission'];

        $appointment = ['menu appointment', 'create appointment', 'edit appointment', 'view appointment'];

        $patient = ['menu patient', 'create patient', 'edit patient', 'view patient'];

        $setting = ['menu setting', 'create setting', 'edit setting', 'view setting'];

        $permission = array_merge(
            $user, $appointment, $patient, $setting
        );

        return $permission;
    }


}
