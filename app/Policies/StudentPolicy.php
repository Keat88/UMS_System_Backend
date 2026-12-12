<?php

namespace App\Policies;

use App\Enums\Permission;

class StudentPolicy extends BasePolicy
{
    protected ?Permission $viewAny = Permission::STUDENTS_VIEW;
    protected ?Permission $view = Permission::STUDENTS_VIEW;
    protected ?Permission $create = Permission::STUDENTS_CREATE;
    protected ?Permission $update = Permission::STUDENTS_MANAGE;
    protected ?Permission $delete = Permission::STUDENTS_MANAGE;
    protected ?Permission $manage = Permission::STUDENTS_MANAGE;
}
