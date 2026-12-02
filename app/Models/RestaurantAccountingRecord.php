<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantAccountingRecord extends Model
{
    protected $table = 'b0095_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'opened_on', 'tax_amount', 'sequence_no'];

    protected $casts = ['opened_on' => 'date', 'tax_amount' => 'decimal:2'];
}
