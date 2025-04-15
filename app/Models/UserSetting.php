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
        'theme_header_text',
        'theme_background',
        'theme_button',
        'theme_button_text',
        'theme_menu',
        'theme_menu_text',
        'theme_input',
        'theme_color',
        'theme_background_color',
        'theme_component_header',
        'theme_component_header_text'
    ];
}
