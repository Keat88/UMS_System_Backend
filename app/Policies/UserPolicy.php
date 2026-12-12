<?php

namespace App\Policies;

use App\Enums\Permission;

class UserPolicy extends BasePolicy
{
    protected ?Permission $viewAny = Permission::USERS_VIEW;
    protected ?Permission $view = Permission::USERS_VIEW;
    protected ?Permission $create = Permission::USERS_MANAGE;
    protected ?Permission $update = Permission::USERS_MANAGE;
    protected ?Permission $delete = Permission::USERS_MANAGE;
    protected ?Permission $manage = Permission::USERS_MANAGE;
}
