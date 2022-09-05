<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingStatistic extends Model
{
    use HasFactory;

    protected $fillable= [
        'route_id', 'start_date', 'booked_seat'
    ];
}
