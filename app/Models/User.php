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

    protected $appends = ['full_name'];

    public function settings()
    {
        return $this->hasOne('App\Models\UserSetting', 'user_id', 'id');
    }

    public function profile()
    {
        return $this->hasOne('App\Models\Profile', 'user_id', 'id')
        ->with(['media']);
    }

    public function getFullNameAttribute(): ?string
    {
        if (!$this->profile) {
            return null;
        }

        return trim(
            "{$this->profile->first_name} {$this->profile->last_name}"
        );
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

        $kit = ['menu kit', 'create kit', 'edit kit', 'view kit'];
        $kit_item = ['menu kit item', 'create kit item', 'edit kit item', 'view kit item'];
        $kit_item_serial = ['menu kit item serial', 'create kit item serial', 'edit kit item serial', 'view kit item serial'];

        $product = ['menu product', 'create product', 'edit product', 'view product'];
        $product_segment = ['menu product segment', 'create product segment', 'edit product segment', 'view product segment'];
        $product_segment_process = ['menu product segment process', 'create product segment process', 'edit product segment process', 'view product segment process'];

        $product_item = ['menu product item', 'create product item', 'edit product item', 'view product item'];

        $manufacture_order = ['menu manufacture order', 'create manufacture order', 'edit manufacture order', 'view manufacture order'];
        $manufacture_order_segment = ['menu manufacture order segment', 'create manufacture order segment', 'edit manufacture order segment', 'view manufacture order segment'];

        $torque_tools = ['menu torque tools', 'create torque tools', 'edit torque tools', 'view torque tools'];

        $quality_inspection = ['menu quality inspection', 'create quality inspection', 'edit quality inspection', 'view quality inspection'];

        $manage_license = ['menu license', 'create license', 'edit license', 'view license'];
        $manage_employee_license = ['menu employee license', 'create employee license', 'edit employee license', 'view employee license'];

        $employee = ['menu employee', 'create employee', 'edit employee', 'view employee'];
        $department = ['menu department', 'create department', 'edit department', 'view department'];

        $permission = array_merge(
            $kit,
            $kit_item,
            $kit_item_serial,

            $product,
            $product_segment,
            $product_segment_process,

            $product_item,

            $manufacture_order,
            $manufacture_order_segment,

            $torque_tools,

            $quality_inspection,

            $manage_license,
            $manage_employee_license,

            $employee,
            $department
        );

        return $permission;
    }


}
