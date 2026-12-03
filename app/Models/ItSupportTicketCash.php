<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItSupportTicketCash extends Model
{
    protected $table = 'b0852_cash';

    protected $fillable = ['currency_code', 'late_fee', 'due_on', 'tax_amount', 'method_name', 'money_state'];

    protected $casts = ['late_fee' => 'decimal:2', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
