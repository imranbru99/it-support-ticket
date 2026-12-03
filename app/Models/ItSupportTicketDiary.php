<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItSupportTicketDiary extends Model
{
    protected $table = 'b0852_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'closed_flag', 'severity', 'witness_name', 'cost_impact'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
