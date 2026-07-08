<?php

namespace Modules\Favorites\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Repositories\BaseRepositoryInterface;
use Modules\Favorites\Models\Favorite;
use Modules\Users\Models\User;

interface FavoriteRepositoryInterface extends BaseRepositoryInterface
{
    public function forUser(User $user): Collection;

    public function findForUser(User $user, Model $favoriteable): ?Favorite;
}
