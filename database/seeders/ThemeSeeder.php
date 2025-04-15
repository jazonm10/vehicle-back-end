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
            '#aa336a' => [
                'properties' => '#aa336a',
                'color' => '#000000'
            ],
            'WATERMELON' => [
                'properties' => '#fc6c85',
                'color' => '#000000'
            ],
            'FLAMINGO' => [
                'properties' => '#fc8eac',
                'color' => '#000000'
            ],
            'CORAL' => [
                'properties' => '#f88379',
                'color' => '#000000'
            ],
            'SALMON' => [
                'properties' => '#ff9999',
                'color' => '#000000'
            ],
            'PASTEL PINK' => [
                'properties' => '#ffd1dc',
                'color' => '#000000'
            ],
            'BUBBLEGUM' => [
                'properties' => '#ffc1cc',
                'color' => '#000000'
            ],
            'DARk PINK' => [
                'properties' => '#e75480',
                'color' => '#000000'
            ],
            'BRIGHT PINK' => [
                'properties' => '#ff007f',
                'color' => '#000000'
            ],
            'ROUGE' => [
                'properties' => '#a94064',
                'color' => '#000000'
            ],
            'NEON PINK' => [
                'properties' => '#ff6ec7',
                'color' => '#000000'
            ],
            'BLUSH' => [
                'properties' => '#de5d83',
                'color' => '#000000'
            ],
            'FUCHSIA' => [
                'properties' => '#c154c1',
                'color' => '#000000'
            ],
            '#363d9c' => [
                'properties' => '#363d9c',
                'color' => '#363d9c'
            ],
            '#F4C2C2' => [
                'properties' => '#F4C2C2',
                'color' => '#000000'
            ],
            '#002855' => [
                'properties' => '#002855',
                'color' => '#ffffff'
            ],
            '#cdb4db' => [
                'properties' => '#cdb4db',
                'color' => '#000000'
            ],
            '#ffc8dd' => [
                'properties' => '#ffc8dd',
                'color' => '#000000'
            ],
            '#ffafcc' => [
                'properties' => '#ffafcc',
                'color' => '#000000'
            ],
            '#bde0fe' => [
                'properties' => '#bde0fe',
                'color' => '#000000'
            ],
            'White' => [
                'properties' => '#ffffff',
                'color' => '#ffffff'
            ],
            'Black' => [
                'properties' => '#000000',
                'color' => '#000000'
            ]
        ];

        foreach ($theme as $key=>$value) {
            var_dump('create user based on role ' . $key . ' name - ' . $value['properties']);
            Theme::create([
                'name' => $key,
                'color' => $value['color'],
                'properties' => $value['properties']
            ]);
        }
    }
}
