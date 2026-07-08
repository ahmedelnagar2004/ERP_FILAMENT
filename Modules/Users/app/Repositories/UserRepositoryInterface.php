<?php

namespace Modules\Users\Repositories;

use Modules\Core\Repositories\BaseRepositoryInterface;
use Modules\Users\Models\User;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email): ?User;
}
