<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceClinicParty extends Model
{
    protected $table = 'b0312_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'consent_on_file', 'external_ref'];

    protected $casts = ['next_visit' => 'date', 'consent_on_file' => 'boolean'];
}
