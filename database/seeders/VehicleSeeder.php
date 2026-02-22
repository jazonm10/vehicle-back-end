<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\Vehicle;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Vehicle::truncate();
        DB::table('vehicles')->insert([

            // ---------- IN STOCK ----------
            [
                'registration_number' => 'AB12CDE',
                'make' => 'Ford',
                'model' => 'Fiesta',
                'year' => 2018,
                'date_purchased' => Carbon::now()->subDays(25),
                'purchase_price' => 4200,
                'auction_transport_fee' => 250,
                'advert_price' => 5995,
                'sold_price' => null,
                'date_sold' => null,
                'cap_value' => 5800,
                'mileage' => 62000,
                'mot_expiry' => Carbon::now()->addMonths(8),
                'notes' => 'Clean example, ready to sell',
            ],

            [
                'registration_number' => 'XY34ZRT',
                'make' => 'Volkswagen',
                'model' => 'Golf',
                'year' => 2017,
                'date_purchased' => Carbon::now()->subDays(40),
                'purchase_price' => 5200,
                'auction_transport_fee' => 300,
                'advert_price' => 7495,
                'sold_price' => null,
                'date_sold' => null,
                'cap_value' => 7300,
                'mileage' => 78000,
                'mot_expiry' => Carbon::now()->addMonths(6),
                'notes' => 'Minor prep completed',
            ],

            // ---------- SOLD THIS MONTH ----------
            [
                'registration_number' => 'LM56QWE',
                'make' => 'BMW',
                'model' => '1 Series',
                'year' => 2016,
                'date_purchased' => Carbon::now()->subDays(50),
                'purchase_price' => 6000,
                'auction_transport_fee' => 350,
                'advert_price' => 8995,
                'sold_price' => 8700,
                'date_sold' => Carbon::now()->subDays(5),
                'cap_value' => 8600,
                'mileage' => 85000,
                'mot_expiry' => Carbon::now()->addMonths(10),
                'notes' => 'Sold quickly',
            ],

            [
                'registration_number' => 'GH78RTY',
                'make' => 'Audi',
                'model' => 'A3',
                'year' => 2015,
                'date_purchased' => Carbon::now()->subDays(60),
                'purchase_price' => 4800,
                'auction_transport_fee' => 300,
                'advert_price' => 6995,
                'sold_price' => 6700,
                'date_sold' => Carbon::now()->subDays(10),
                'cap_value' => 6800,
                'mileage' => 92000,
                'mot_expiry' => Carbon::now()->addMonths(5),
                'notes' => 'Strong margin',
            ],

            // ---------- SOLD LAST MONTH ----------
            [
                'registration_number' => 'JK90UIO',
                'make' => 'Toyota',
                'model' => 'Yaris',
                'year' => 2019,
                'date_purchased' => Carbon::now()->subDays(90),
                'purchase_price' => 5500,
                'auction_transport_fee' => 200,
                'advert_price' => 7995,
                'sold_price' => 7800,
                'date_sold' => Carbon::now()->subMonth()->addDays(3),
                'cap_value' => 7700,
                'mileage' => 54000,
                'mot_expiry' => Carbon::now()->addMonths(9),
                'notes' => 'Excellent condition',
            ],

        ]);
    }
}
