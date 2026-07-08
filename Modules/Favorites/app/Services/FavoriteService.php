<?php

namespace Modules\Favorites\Services;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\Favorites\Repositories\FavoriteRepositoryInterface;
use Modules\Users\Models\User;

class FavoriteService
{
    public function __construct(protected FavoriteRepositoryInterface $favorites) {}

    public function list(User $user): Collection
    {
        return $this->favorites->forUser($user);
    }

    public function toggle(User $user, Model $favoriteable): bool
    {
        $existing = $this->favorites->findForUser($user, $favoriteable);

        if ($existing) {
            $this->favorites->delete($existing);

            return false;
        }

        $this->favorites->create([
            'user_id' => $user->id,
            'favoriteable_type' => $favoriteable->getMorphClass(),
            'favoriteable_id' => $favoriteable->getKey(),
        ]);

        return true;
    }
}
