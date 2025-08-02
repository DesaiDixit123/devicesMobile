<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Device extends Model
{
   use HasFactory;

    // Table name (optional if same as plural model name)
    protected $table = 'devices';

    // Fields allowed for mass assignment
    protected $fillable = [
        'device_id',
        'mobile',
        'otp',
    ];
}
