<?php

namespace Modules\Admins\Repositories;

use Modules\Admins\Models\Admin;
use Modules\Core\Repositories\EloquentBaseRepository;

class EloquentAdminRepository extends EloquentBaseRepository implements AdminRepositoryInterface
{
    public function __construct(Admin $model)
    {
        parent::__construct($model);
    }

    public function findByEmail(string $email): ?Admin
    {
        return $this->model->newQuery()->where('email', $email)->first();
    }
}
