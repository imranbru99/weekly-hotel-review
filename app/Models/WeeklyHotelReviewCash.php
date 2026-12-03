<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyHotelReviewCash extends Model
{
    protected $table = 'b0574_cash';

    protected $fillable = ['money_title', 'due_on', 'tax_amount', 'receipt_sent', 'late_fee', 'money_note'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
