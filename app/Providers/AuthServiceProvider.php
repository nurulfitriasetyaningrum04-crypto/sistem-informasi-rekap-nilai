<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        //
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('admin', function ($user) {
            return $user->role == 'admin';
        });

        Gate::define('dosen', function ($user) {
            return $user->role == 'dosen';
        });

        Gate::define('mahasiswa', function ($user) {
            return $user->role == 'mahasiswa';
        });
    }
}