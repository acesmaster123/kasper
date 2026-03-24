<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueueCounter extends Model
{
    protected $fillable = ['counter_name', 'last_number'];
    
    public $timestamps = true;
}