<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogDescription extends Model
{
    const CREATED_AT = null;
    const UPDATED_AT = 'modified';

    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class);
    }
}
