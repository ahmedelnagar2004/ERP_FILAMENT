<?php

namespace Modules\Favorites\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\Core\Repositories\EloquentBaseRepository;
use Modules\Favorites\Models\Favorite;
use Modules\Users\Models\User;

class EloquentFavoriteRepository extends EloquentBaseRepository implements FavoriteRepositoryInterface
{
    public function __construct(Favorite $model)
    {
        parent::__construct($model);
    }

    public function forUser(User $user): Collection
    {
        return $this->model->newQuery()->where('user_id', $user->id)->with('favoriteable')->get();
    }

    public function findForUser(User $user, Model $favoriteable): ?Favorite
    {
        return $this->model->newQuery()
            ->where('user_id', $user->id)
            ->where('favoriteable_type', $favoriteable->getMorphClass())
            ->where('favoriteable_id', $favoriteable->getKey())
            ->first();
    }
}
