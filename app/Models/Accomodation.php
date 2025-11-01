<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Accomodation extends Model
{
    use HasFactory;

    protected $table = "accomodations";

    public function event()
    {
        return $this->belongsTo(EventSetting::class, 'event_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'customer_id', 'id');
    }

    // If you just want the latest payment
    public function latestPayment()
    {
        return $this->hasOne(Payment::class, 'customer_id', 'id')->latestOfMany();
    }

    public function eventSetting()
    {
        return $this->belongsTo(EventSetting::class, 'event_id', 'event_id');
    }
}
