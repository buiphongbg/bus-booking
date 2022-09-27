<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class BusType
 * @package App\Models
 * @property int $id
 * @property string $name
 * @property int $seat_quantity
 * @property int $status
 * @property array $layout_config
 * @property string $status_text
 */
class BusType extends Model
{
    const LEVELS = [
        'B' => 'upper_level',
        'A' => 'lower_level'
    ];

    use HasFactory;

    protected $fillable = [
        'name', 'seat_quantity', 'status', 'layout_config'
    ];

    protected $casts = [
        'layout_config' => 'array'
    ];

    public function getCode(): string
    {
        if($this->id == 1){
            return "STANDARD";
        }else{
            return "VIP";
        }
    }

    public function getStatusTextAttribute(): string
    {
        return match ($this->status) {
            1 => 'Active',
            0 => 'Inactive'
        };
    }
}
