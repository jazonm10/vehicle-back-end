<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Theme;

class ThemeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Theme::truncate();
        $theme = [
            'Joomla' => 'background: linear-gradient(to right, #1e3c72, #2a5298);',
            'DeepPurple' => 'background: linear-gradient(to right, #673ab7, #512da8);',
            'Amethyst' => 'background: linear-gradient(to right, #9d50bb, #6e48aa);',
            'ElectricViolet' => 'background: linear-gradient(to right, #4776e6, #8e54e9);',
            'Skyline' => 'background: linear-gradient(to right, #1488cc, #2b32b2);',
            'Lawrencium' => 'background: linear-gradient(to right, #0f0c29, #302b63, #24243e);',
            'SublimeVivid' => 'background: linear-gradient(to right, #fc466b, #3f5efb);',
            'CanYouFeelTheLoveTonight' => 'background: linear-gradient(to right, #4568dc, #b06ab3);',
            'Quepal' => 'background: linear-gradient(to right, #11998e, #38ef7d);',
            'Meridian' => 'background: linear-gradient(to right, #283c86, #45a247);',
            'Mojito' => 'background: linear-gradient(to right, #1d976c, #93f9b9);'
        ];

        foreach ($theme as $key=>$value) {
            var_dump('create user based on role ' . $key . ' name - ' . $value);
            Theme::create([
                'name' => $key,
                'properties' => $value
            ]);
        }
    }
}
