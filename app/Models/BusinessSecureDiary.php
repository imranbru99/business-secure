<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSecureDiary extends Model
{
    protected $table = 'b0979_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'follow_up_on', 'next_step', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
