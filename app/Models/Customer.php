<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    //
    Protected $fillable = ['name', 'email', 'phone', 'address','photo'];
}
