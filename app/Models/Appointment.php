<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    
    protected $table = 'appointments';

 
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'service',
        'date',
        'time',
        'status',
    ];

    
    public function person()
    {
        return $this->belongsTo(Person::class, 'user_id', 'id');
    }

  
    protected $attributes = [
        'status' => 'Scheduled',
    ];
}
