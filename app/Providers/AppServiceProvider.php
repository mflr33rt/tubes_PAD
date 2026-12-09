<?php

namespace App\Providers;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // URL berbahasa Indonesia: /pengumpulan/tambah, /pengumpulan/5/ubah
        Route::resourceVerbs(['create' => 'tambah', 'edit' => 'ubah']);
        Paginator::defaultView('partials.pagination');

        // Satu Gate per hak akses; dipakai lewat middleware `can:` dan direktif @can di Blade.
        foreach (Role::PERMISSIONS as $permission) {
            Gate::define($permission, fn (User $user) => $user->hasPermission($permission));
        }
    }
}
