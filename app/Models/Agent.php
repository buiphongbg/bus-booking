<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


/**
 * Class Agent
 * @package App\Models
 * @property int $id
 * @property string $code
 * @property string $name
 */
class Agent extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'phone'];
}
