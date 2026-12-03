<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionDashboardCash extends Model
{
    protected $table = 'b0157_cash';

    protected $fillable = ['money_title', 'method_name', 'reference_code', 'chase_on', 'receipt_sent', 'approved_flag'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
