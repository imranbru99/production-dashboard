<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionDashboardCrew extends Model
{
    protected $table = 'b0157_crew';

    protected $fillable = ['role_title', 'shift_name', 'hourly_rate', 'phone_no', 'review_on', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
