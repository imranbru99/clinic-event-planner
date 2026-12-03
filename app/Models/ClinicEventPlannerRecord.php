<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicEventPlannerRecord extends Model
{
    protected $table = 'b0333_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'channel_name', 'location_name', 'window_end'];

    protected $casts = ['fee_amount' => 'decimal:2', 'window_end' => 'datetime'];
}
