<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PassengerType extends Model
{
    protected $fillable = [
        'name',
    ];
    public function discounts()
    {
      return $this->hasMany(Discount::class, 'passenger_type_id');
    }

      public function fares()
    {
        return $this->hasMany(Fare::class, 'passenger_type_id');
    }
}
