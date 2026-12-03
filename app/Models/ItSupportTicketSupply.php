<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItSupportTicketSupply extends Model
{
    protected $table = 'b0852_supply';

    protected $fillable = ['contact_name', 'quality_ok', 'warehouse_name', 'supply_note', 'pack_qty', 'preferred'];

    protected $casts = ['quality_ok' => 'boolean', 'preferred' => 'boolean'];
}
