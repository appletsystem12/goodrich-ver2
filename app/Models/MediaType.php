<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MediaType extends Model
{
    public $timestamps = false;

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class)->orderBy('photo_sorting');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class)->orderBy('video_sorting');
    }
}
