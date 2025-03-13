<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    /** @use HasFactory<\Database\Factories\UserSettingFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id', 'is_dark',
        'theme_header',
        'theme_background',
        'theme_button',
        'theme_menu',
        'theme_input'
    ];
}
