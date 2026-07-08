<?php

namespace Modules\Admins\Filament\Resources\AdminResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Admins\Filament\Resources\AdminResource;

class CreateAdmin extends CreateRecord
{
    protected static string $resource = AdminResource::class;
}
