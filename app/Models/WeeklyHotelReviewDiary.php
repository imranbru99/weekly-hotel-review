<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyHotelReviewDiary extends Model
{
    protected $table = 'b0574_diary';

    protected $fillable = ['entry_title', 'location_name', 'closed_flag', 'witness_name', 'minutes_spent', 'diary_note'];

    protected $casts = ['closed_flag' => 'boolean'];
}
