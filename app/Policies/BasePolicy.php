<?php

namespace App\Policies;

use App\Enums\Permission;
use App\Models\User;

abstract class BasePolicy
{
    protected ?Permission $viewAny = null;
    protected ?Permission $view = null;
    protected ?Permission $create = null;
    protected ?Permission $update = null;
    protected ?Permission $delete = null;
    protected ?Permission $manage = null;

    public function viewAny(User $user): bool
    {
        return $this->allows($user, $this->viewAny);
    }

    public function view(User $user, mixed $model = null): bool
    {
        return $this->allows($user, $this->view);
    }

    public function create(User $user): bool
    {
        return $this->allows($user, $this->create ?? $this->manage);
    }

    public function update(User $user, mixed $model = null): bool
    {
        return $this->allows($user, $this->update ?? $this->manage);
    }

    public function delete(User $user, mixed $model = null): bool
    {
        return $this->allows($user, $this->delete ?? $this->manage);
    }

    public function manage(User $user): bool
    {
        return $this->allows($user, $this->manage);
    }

    private function allows(User $user, ?Permission $permission): bool
    {
        return $permission !== null && $user->hasPermission($permission);
    }
}
