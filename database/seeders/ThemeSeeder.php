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
            'Main Theme' => [
                'properties' => 'background: linear-gradient(172deg, rgba(0,40,85,1) 56%, rgba(98,187,70,1) 100%);',
                'color' => '#002855'
            ],
            'Main Theme II' => [
                'properties' => 'background: rgba(0,40,85,1);',
                'color' => '#002855'
            ],
            'White' => [
                'properties' => 'background: #ffffff;',
                'color' => '#ffffff'
            ],
            'Joomla' => [
                'properties' => 'background: linear-gradient(to right, #1e3c72, #2a5298);',
                'color' => '#1e3c72'
            ],
            'DeepPurple' => [
                'properties' => 'background: linear-gradient(to right, #673ab7, #512da8);',
                'color' => '#673ab7'
            ],
            'Amethyst' => [
                'properties' => 'background: linear-gradient(to right, #9d50bb, #6e48aa);',
                'color' => '#9d50bb'
            ],
            'ElectricViolet' => [
                'properties' => 'background: linear-gradient(to right, #4776e6, #8e54e9);',
                'color' => '#4776e6'
            ],
            'Skyline' => [
                'properties' => 'background: linear-gradient(to right, #1488cc, #2b32b2);',
                'color' => '#1488cc'
            ],
            'Lawrencium' => [
                'properties' => 'background: linear-gradient(to right, #0f0c29, #302b63, #24243e);',
                'color' => '#0f0c29'
            ],
            'SublimeVivid' => [
                'properties' => 'background: linear-gradient(to right, #fc466b, #3f5efb);',
                'color' => '#fc466b'
            ],
            'CanYouFeelTheLoveTonight' => [
                'properties' => 'background: linear-gradient(to right, #4568dc, #b06ab3);',
                'color' => '#4568dc'
            ],
            'Quepal' => [
                'properties' => 'background: linear-gradient(to right, #11998e, #38ef7d);',
                'color' => '#11998e'
            ],
            'Meridian' => [
                'properties' => 'background: linear-gradient(to right, #283c86, #45a247);',
                'color' => '#283c86'
            ],
            'Mojito' => [
                'properties' => 'background: linear-gradient(to right, #1d976c, #93f9b9);',
                'color' => '#1d976c'
            ]
        ];

        foreach ($theme as $key=>$value) {
            // var_dump('create user based on role ' . $key . ' name - ' . $value);
            Theme::create([
                'name' => $key,
                'color' => $value['color'],
                'properties' => $value['properties']
            ]);
        }
    }
}
