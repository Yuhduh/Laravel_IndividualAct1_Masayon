<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class candidates extends Model
{
    protected $table = "candidates";
    protected $fillable = ["first_name", "middle_name", "last_name", "gender", "address", "position", "party"]; 
}
