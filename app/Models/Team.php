<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Team extends Model
{
    protected $table = 'team';

    protected $fillable = [
        'user_id',
        'job_title',
        'description',
        'hire_date'
    ];

    public $timestamps = true;

    protected $casts = [
        'hire_date' => 'date'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
