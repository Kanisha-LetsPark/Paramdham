<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GenderSetting extends Model
{
    use HasFactory;

    protected $table = 'gender_settings';

    protected $fillable = ['name','color_code'];

}
