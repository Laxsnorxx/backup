<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TripSchedule extends Model
{
    use HasFactory;

    protected $table = 'trip_schedules';

    protected $fillable = [
        'start_date',
        'end_date',
        'specific_days',
        'cancelled_days',
        'cancellation_reason',
        'trip_id',
    ];

    // protected $casts = [
    //     'specific_days' => 'array',
    //     'trip_id' => 'array',
    //     'cancelled_days' => 'array',
    // ];

    // public function trip()
    // {
    //     return $this->belongsTo(TripManagement::class, 'trip_id');
    // }
    
}
