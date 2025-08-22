<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $fillable = [
      'origin',
      'destination',
    ];
    public function fares()
    {
        return $this->hasMany(Fare::class, 'routes_id');
    }
}
