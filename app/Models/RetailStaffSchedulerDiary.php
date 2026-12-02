<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailStaffSchedulerDiary extends Model
{
    protected $table = 'b0015_diary';

    protected $fillable = ['entry_title', 'happened_on', 'entry_body', 'severity', 'public_flag', 'next_step'];

    protected $casts = ['happened_on' => 'date', 'public_flag' => 'boolean'];
}
