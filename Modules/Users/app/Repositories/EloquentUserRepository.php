<?php

namespace Modules\Users\Repositories;

use Modules\Core\Repositories\EloquentBaseRepository;
use Modules\Users\Models\User;

class EloquentUserRepository extends EloquentBaseRepository implements UserRepositoryInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->model->newQuery()->where('email', $email)->first();
    }
}
