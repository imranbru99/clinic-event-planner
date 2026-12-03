<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicEventPlannerCrew extends Model
{
    protected $table = 'b0333_crew';

    protected $fillable = ['badge_code', 'emergency_name', 'language_name', 'shift_name', 'hired_on', 'overtime_ok'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
