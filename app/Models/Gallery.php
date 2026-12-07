<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    const UPDATED_AT = null;

    public function mediaType(): BelongsTo
    {
        return $this->belongsTo(MediaType::class);
    }

    public function getImageUrlAttribute(): string
    {
        $path = implode('/', array_map('rawurlencode', explode('/', ltrim((string) $this->attached_file, '/'))));

        return 'https://www.goodrichcereals.com/public/assets/uploads/' . $path;
    }
}
