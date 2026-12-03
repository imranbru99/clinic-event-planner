<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicEventPlannerParty extends Model
{
    protected $table = 'b0333_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'window_end', 'external_ref'];

    protected $casts = ['next_visit' => 'date', 'window_end' => 'datetime'];
}
