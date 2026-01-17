<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lesson extends Model
{
    protected $fillable = [
        'module_id',
        'title',
        'slug',
        'video_url',
        'content',
        'duration_minutes',
        'sort_order'
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
