<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyHotelReviewSupply extends Model
{
    protected $table = 'b0574_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'lead_days', 'preferred', 'min_order', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
