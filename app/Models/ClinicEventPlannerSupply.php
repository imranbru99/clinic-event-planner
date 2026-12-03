<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicEventPlannerSupply extends Model
{
    protected $table = 'b0333_supply';

    protected $fillable = ['sku_code', 'preferred', 'contact_name', 'min_order', 'contract_until', 'supply_note'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
