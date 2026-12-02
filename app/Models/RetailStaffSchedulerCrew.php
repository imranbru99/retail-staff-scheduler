<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailStaffSchedulerCrew extends Model
{
    protected $table = 'b0015_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'station_name', 'badge_code', 'emergency_name'];

    protected $casts = [];
}
