<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionDashboardDiary extends Model
{
    protected $table = 'b0157_diary';

    protected $fillable = ['location_name', 'entry_body', 'severity', 'cost_impact', 'happened_on', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
