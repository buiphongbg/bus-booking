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
 * @property int $tuyen_id
 * @property int $origin_tuyen_id
 * @property Tuyen $tuyen
 */
class TuyenHour extends Model
{
    use HasFactory;

    protected $fillable = ['tuyen_id', 'hour', 'status'];

    public function tuyen()
    {
        return $this->belongsTo(Tuyen::class);
    }

    public function getOriginTuyenIdAttribute(): int
    {
        return !empty($this->tuyen->parent_id) ? $this->tuyen->parent_id : $this->tuyen->id;
    }
}
