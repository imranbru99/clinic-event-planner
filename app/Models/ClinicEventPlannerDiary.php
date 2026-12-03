<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicEventPlannerDiary extends Model
{
    protected $table = 'b0333_diary';

    protected $fillable = ['owner_name', 'location_name', 'follow_up_on', 'closed_flag', 'entry_body', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
