<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionDashboardParty extends Model
{
    protected $table = 'b0157_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'since_on', 'source_name', 'sequence_no'];

    protected $casts = ['since_on' => 'date'];
}
