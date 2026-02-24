<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class gym extends Model
{
    
    protected $filable=[
        'name',
        'longitude',
        'latitude',
        'description'
    ];
  
}
