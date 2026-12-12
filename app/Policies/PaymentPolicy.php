<?php

namespace App\Policies;

use App\Enums\Permission;

class PaymentPolicy extends BasePolicy
{
    protected ?Permission $viewAny = Permission::FINANCE_VIEW;
    protected ?Permission $view = Permission::FINANCE_VIEW;
    protected ?Permission $create = Permission::FINANCE_MANAGE;
    protected ?Permission $update = Permission::FINANCE_MANAGE;
    protected ?Permission $delete = Permission::FINANCE_MANAGE;
    protected ?Permission $manage = Permission::FINANCE_MANAGE;
}
