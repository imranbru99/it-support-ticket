<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItSupportTicketCrew extends Model
{
    protected $table = 'b0852_crew';

    protected $fillable = ['station_name', 'emergency_name', 'language_name', 'hourly_rate', 'hours_week', 'active_crew'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
