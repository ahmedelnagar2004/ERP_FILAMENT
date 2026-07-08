<?php

namespace Modules\Admins\Repositories;

use Modules\Admins\Models\Admin;
use Modules\Core\Repositories\BaseRepositoryInterface;

interface AdminRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email): ?Admin;
}
