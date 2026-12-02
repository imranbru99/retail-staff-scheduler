<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailStaffSchedulerCash extends Model
{
    protected $table = 'b0015_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'receipt_sent', 'late_fee', 'money_note'];

    protected $casts = ['due_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
