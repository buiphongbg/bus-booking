<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $start_date
 * @property string $end_date
 * @property string $description
 */
class Holiday extends Model
{
    use HasFactory;

    protected $fillable = ['start_date', 'end_date', 'lock_status', 'description'];
}
