<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyHotelReviewRecord extends Model
{
    protected $table = 'b0574_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'priority_band', 'window_start', 'renewal_on'];

    protected $casts = ['checked_in' => 'boolean', 'window_start' => 'datetime', 'renewal_on' => 'date'];
}
