<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
      protected $filable=[
        'user_id',
        'bundle_id'
    ];
}
