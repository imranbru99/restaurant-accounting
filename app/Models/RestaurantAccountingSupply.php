<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantAccountingSupply extends Model
{
    protected $table = 'b0095_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'preferred', 'contract_until', 'quality_ok', 'supply_note'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
