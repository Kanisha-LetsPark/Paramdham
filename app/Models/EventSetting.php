<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventSetting extends Model
{
    use HasFactory;

    protected $table = 'event_settings';

    protected $guarded = []; 

    public function payments()
    {
        return $this->hasMany(Payment::class, 'event_id');
    }
}
