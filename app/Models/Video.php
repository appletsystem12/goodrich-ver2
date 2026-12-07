<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Video extends Model
{
    const UPDATED_AT = null;

    public function mediaType(): BelongsTo
    {
        return $this->belongsTo(MediaType::class);
    }
}
