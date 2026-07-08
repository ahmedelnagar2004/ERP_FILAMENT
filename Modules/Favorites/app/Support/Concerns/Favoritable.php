<?php

namespace Modules\Favorites\Support\Concerns;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Favorites\Models\Favorite;

trait Favoritable
{
    public function favorites(): MorphMany
    {
        return $this->morphMany(Favorite::class, 'favoriteable');
    }
}
