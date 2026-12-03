<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenanceClinicSupply extends Model
{
    protected $table = 'b0334_supply';

    protected $fillable = ['sku_code', 'preferred', 'contact_name', 'contract_until', 'warehouse_name', 'supply_note'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
