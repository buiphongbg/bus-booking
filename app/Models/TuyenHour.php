<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TuyenHour
 * @package App\Models
 * @property int $id
 * @property string $hour
 * @property int $status
 */
class TuyenHour extends Model
{
    use HasFactory;
    protected $fillable = ['tuyen_id', 'hour', 'status'];
}
