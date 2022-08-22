<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $setting_key
 * @property string $setting_value
 */
class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['setting_key', 'setting_value'];
}
