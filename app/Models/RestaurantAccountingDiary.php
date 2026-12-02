<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantAccountingDiary extends Model
{
    protected $table = 'b0095_diary';

    protected $fillable = ['entry_title', 'location_name', 'follow_up_on', 'entry_body', 'severity', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date'];
}
