<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
 protected $filable=[
        'name',
        'status',
        'usage',
        'model_no',
        'value'
    ];
}
