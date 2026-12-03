<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItSupportTicketRecord extends Model
{
    protected $table = 'b0852_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'due_on', 'reference_code', 'handler_name'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'due_on' => 'date'];
}
