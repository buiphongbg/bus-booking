<?php


namespace App\Dtos;


use App\Models\BusType;
use App\Models\Route;
use Spatie\LaravelData\Data;

class BusOrderItemData extends Data
{
    public function __construct(
        public string $booking_code,
        public int $index,
        public int $is_holiday,
        public bool $locked,
        public int $pick_up_route_hour_id,
        public string $hour,
        public int $route_hour_id,
        public Route $route,
        public BusType $bus_type
    )
    {
    }
}
