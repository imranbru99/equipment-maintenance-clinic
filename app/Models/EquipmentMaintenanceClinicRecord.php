<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenanceClinicRecord extends Model
{
    protected $table = 'b0334_record';

    protected $fillable = ['asset_code', 'fault_title', 'downtime_hr', 'repair_cost', 'fee_amount', 'balance_due'];

    protected $casts = ['repair_cost' => 'decimal:2', 'fee_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
