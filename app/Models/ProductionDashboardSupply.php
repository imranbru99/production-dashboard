<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionDashboardSupply extends Model
{
    protected $table = 'b0157_supply';

    protected $fillable = ['item_name', 'sku_code', 'pack_qty', 'contact_name', 'contract_until', 'tax_number'];

    protected $casts = ['contract_until' => 'date'];
}
