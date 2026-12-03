<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSecureParty extends Model
{
    protected $table = 'b0979_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'money_amount', 'handler_name', 'balance_due'];

    protected $casts = ['money_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
