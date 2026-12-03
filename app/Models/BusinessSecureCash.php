<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSecureCash extends Model
{
    protected $table = 'b0979_cash';

    protected $fillable = ['money_title', 'payer_name', 'paid_amount', 'currency_code', 'late_fee', 'money_note'];

    protected $casts = ['paid_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
