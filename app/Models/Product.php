<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table ='product';
    protected $fillable = [
        'image',
        'vehicle_name',
        'kms_run',
        'owner',
        'years',
        'price',
        'number_plate',
        'rc_book_number',
        'seller_id',
        'sold'
    ];

   
    public function seller()
    {
        return $this->belongsTo(Person::class, 'seller_id');
    }
}
