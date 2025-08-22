<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Trip extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'route_id',
        'vessel_id',
        'departure_time',
        'travel_duration',
        'status',
    ];
    // Define relationships if necessary
    public function tripSchedules()
    {
        return $this->hasMany(TripSchedule::class);
    }
}