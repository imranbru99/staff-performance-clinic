<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceClinicRecord extends Model
{
    protected $table = 'b0312_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'opened_on', 'due_on', 'tax_amount'];

    protected $casts = ['fee_amount' => 'decimal:2', 'opened_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
