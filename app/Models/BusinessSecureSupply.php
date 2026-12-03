<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSecureSupply extends Model
{
    protected $table = 'b0979_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'next_delivery', 'supply_note', 'tax_number'];

    protected $casts = ['next_delivery' => 'date'];
}
