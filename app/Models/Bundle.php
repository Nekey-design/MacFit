<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bundle extends Model
{
      protected $filable=[
        'name',
        'start_time',
        'duration',
        'category_id',
        'description'
    ];
}
