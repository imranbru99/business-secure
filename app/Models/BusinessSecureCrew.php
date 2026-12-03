<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSecureCrew extends Model
{
    protected $table = 'b0979_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'phone_no', 'hired_on', 'station_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
