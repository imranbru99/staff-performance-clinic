<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceClinicSupply extends Model
{
    protected $table = 'b0312_supply';

    protected $fillable = ['sku_code', 'last_cost', 'min_order', 'warehouse_name', 'supply_note', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
