<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Bed;

class Room extends Model
{
    use HasFactory;

    protected $table = 'rooms';

    protected $guarded = []; 


    public function beds(){
        return $this->hasMany(Bed::class, 'room_id'); // Adjust 'room_id' if your foreign key differs
    }


}

