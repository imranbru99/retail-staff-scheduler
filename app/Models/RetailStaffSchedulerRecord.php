<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailStaffSchedulerRecord extends Model
{
    protected $table = 'b0015_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'on_hand', 'window_start', 'source_name'];

    protected $casts = ['window_start' => 'datetime'];
}
