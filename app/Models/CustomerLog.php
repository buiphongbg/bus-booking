<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $customer_id
 * @property string $action
 * @property string $reason
 * @property int $created_by
 */
class CustomerLog extends Model
{
    protected $fillable = [
        'customer_id', 'action', 'reason', 'created_by'
    ];
}
