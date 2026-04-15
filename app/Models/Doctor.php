<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $table = 'doctors';

    protected $fillable = [
        'full_name',
        'specialization',
        'phone',
        'email'
    ];

    public $timestamps = true;
}
