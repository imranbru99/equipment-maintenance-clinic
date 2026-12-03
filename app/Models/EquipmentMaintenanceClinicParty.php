<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenanceClinicParty extends Model
{
    protected $table = 'b0334_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'external_ref', 'renewal_on'];

    protected $casts = ['next_visit' => 'date', 'renewal_on' => 'date'];
}
