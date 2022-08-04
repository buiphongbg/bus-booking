<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'phone', 'personal_id', 
        'vip_number', 'email', 'dob', 
        'alt_phone', 'booked_count'
    ];
}
