<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailStaffSchedulerSupply extends Model
{
    protected $table = 'b0015_supply';

    protected $fillable = ['supplier_name', 'item_name', 'lead_days', 'min_order', 'quality_ok', 'supply_note'];

    protected $casts = ['quality_ok' => 'boolean'];
}
