<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantAccountingCash extends Model
{
    protected $table = 'b0095_cash';

    protected $fillable = ['money_title', 'due_on', 'net_amount', 'reference_code', 'approved_flag', 'money_note'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
