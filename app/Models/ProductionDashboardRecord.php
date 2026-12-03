<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionDashboardRecord extends Model
{
    protected $table = 'b0157_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'unit_cost', 'due_on', 'money_amount'];

    protected $casts = ['unit_cost' => 'decimal:2', 'due_on' => 'date', 'money_amount' => 'decimal:2'];
}
