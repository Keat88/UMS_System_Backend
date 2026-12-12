<?php

namespace App\Policies;

use App\Enums\Permission;

class TeacherPolicy extends BasePolicy
{
    protected ?Permission $viewAny = Permission::TEACHERS_VIEW;
    protected ?Permission $view = Permission::TEACHERS_VIEW;
    protected ?Permission $create = Permission::TEACHERS_MANAGE;
    protected ?Permission $update = Permission::TEACHERS_MANAGE;
    protected ?Permission $delete = Permission::TEACHERS_MANAGE;
    protected ?Permission $manage = Permission::TEACHERS_MANAGE;
}
