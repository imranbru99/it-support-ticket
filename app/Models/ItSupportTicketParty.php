<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItSupportTicketParty extends Model
{
    protected $table = 'b0852_party';

    protected $fillable = ['account_name', 'contact_name', 'money_amount', 'balance_due', 'renewal_on', 'sequence_no'];

    protected $casts = ['money_amount' => 'decimal:2', 'balance_due' => 'decimal:2', 'renewal_on' => 'date'];
}
