<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceClinicCrew extends Model
{
    protected $table = 'b0312_crew';

    protected $fillable = ['phone_no', 'hours_week', 'skill_name', 'badge_code', 'language_name', 'shift_name'];

    protected $casts = [];
}
