<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductLog extends Model
{
    /** @use HasFactory<\Database\Factories\ProductLogFactory> */
    use HasFactory;

    protected $fillable = [
        'product_id',
        'product_status_id',
        'remarks',
        'job',
        'manage_user',
    ];


    public function status()
    {
        return $this->hasOne('App\Models\ProductStatus', 'id', 'product_status_id');
    }


    public function history()
    {
        return $this->hasMany('App\Models\ProductLogs', 'product_id', 'id');
    }

}
