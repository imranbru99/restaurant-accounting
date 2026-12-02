<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantAccountingParty extends Model
{
    protected $table = 'b0095_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'house_account', 'quantity_count', 'balance_due'];

    protected $casts = ['house_account' => 'boolean', 'balance_due' => 'decimal:2'];
}
