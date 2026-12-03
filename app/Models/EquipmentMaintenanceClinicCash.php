<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenanceClinicCash extends Model
{
    protected $table = 'b0334_cash';

    protected $fillable = ['currency_code', 'approved_flag', 'issued_on', 'tax_amount', 'method_name', 'money_state'];

    protected $casts = ['approved_flag' => 'boolean', 'issued_on' => 'date', 'tax_amount' => 'decimal:2'];
}
