<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantAccountingCrew extends Model
{
    protected $table = 'b0095_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'hired_on', 'overtime_ok', 'badge_code', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
