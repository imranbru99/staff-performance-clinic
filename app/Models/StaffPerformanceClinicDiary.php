<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceClinicDiary extends Model
{
    protected $table = 'b0312_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'next_step', 'happened_at', 'follow_up_on', 'entry_body'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
