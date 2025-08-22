<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fare extends Model
{
    protected $fillable = [
        'fare',
        'routes_id',
        'passenger_type_id',
    ];
    public function route()
    {
        return $this->belongsTo(Route::class, 'routes_id');
    }
     public function passengerType()
    {
        return $this->belongsTo(PassengerType::class, 'passenger_type_id');
    }
}
