<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerBookDetail
 * @package App\Models
 * @property int $customer_id
 * @property string $payment_method
 * @property int $created_by
 */
class CustomerBookDetail extends Model
{
    use HasFactory;

    protected $fillable = ['customer_id', 'payment_method', 'created_by'];
}
