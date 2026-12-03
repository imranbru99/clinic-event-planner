<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicEventPlannerCash extends Model
{
    protected $table = 'b0333_cash';

    protected $fillable = ['currency_code', 'money_note', 'issued_on', 'tax_amount', 'paid_amount', 'receipt_sent'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
