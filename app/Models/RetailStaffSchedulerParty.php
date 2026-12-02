<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailStaffSchedulerParty extends Model
{
    protected $table = 'b0015_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'due_on', 'balance_due'];

    protected $casts = ['lifetime_spend' => 'decimal:2', 'due_on' => 'date', 'balance_due' => 'decimal:2'];
}
