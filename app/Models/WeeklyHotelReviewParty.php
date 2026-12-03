<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyHotelReviewParty extends Model
{
    protected $table = 'b0574_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'priority_band', 'location_name', 'handler_name'];

    protected $casts = [];
}
