<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSecureRecord extends Model
{
    protected $table = 'b0979_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'opened_on', 'channel_name', 'location_name'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date', 'opened_on' => 'date'];
}
