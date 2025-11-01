<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'customer_id',
        'event_id',
        'amount',
        'date_of_payment',
        'mode_of_payment',
        'attachment',
        'status',
    ];

    public function event()
    {
        return $this->belongsTo(EventSetting::class, 'event_id', 'event_id');
    }

    public function accomodation()
    {
        return $this->belongsTo(Accomodation::class, 'customer_id', 'id');
    }
}

