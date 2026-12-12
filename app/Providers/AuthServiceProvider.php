<?php

namespace App\Providers;

use App\Enums\Permission;
use App\Models\Payment;
use App\Models\Students;
use App\Models\Teachers;
use App\Models\User;
use App\Policies\PaymentPolicy;
use App\Policies\StudentPolicy;
use App\Policies\TeacherPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        User::class => UserPolicy::class,
        Students::class => StudentPolicy::class,
        Teachers::class => TeacherPolicy::class,
        Payment::class => PaymentPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        foreach (Permission::cases() as $permission) {
            Gate::define(
                $permission->value,
                static fn (?User $user): bool => $user !== null && $user->hasPermission($permission)
            );
        }
    }
}
