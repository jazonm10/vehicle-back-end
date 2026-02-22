<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Vehicle extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\VehicleFactory> */
    use HasFactory, InteractsWithMedia;


    protected $fillable = [
        'registration_number',
        'make', 'model', 'year',
        'date_purchased', 'purchase_price', 'auction_transport_fee',
        'advert_price', 'sold_price', 'date_sold', 'cap_value',
        'mileage', 'mot_expiry', 'notes'
    ];
}
