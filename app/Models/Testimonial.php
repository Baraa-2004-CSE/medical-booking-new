<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    protected $table = 'testimonials';

    protected $fillable = [
        'user_id',
        'profession',
        'comment',
        'rating',
        'is_approved'
    ];

    public $timestamps = true;

    protected $casts = [
        'rating' => 'integer',
        'is_approved' => 'boolean'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
