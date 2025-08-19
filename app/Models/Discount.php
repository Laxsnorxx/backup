<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
     protected $fillable = [
      'passenger_type_id',
      'percents',
    ];
    public function passengerType()
    {
        return $this->belongsTo(PassengerType::class, 'passenger_type_id');
    }
}
