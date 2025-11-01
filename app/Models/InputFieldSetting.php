<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InputFieldSetting extends Model
{
    use HasFactory;

    protected $table = "input_field_settings";

    protected $fillable = ['name','code'];

}
