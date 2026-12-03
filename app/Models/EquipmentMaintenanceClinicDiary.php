<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaintenanceClinicDiary extends Model
{
    protected $table = 'b0334_diary';

    protected $fillable = ['owner_name', 'location_name', 'follow_up_on', 'closed_flag', 'attachment_ref', 'next_step'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
