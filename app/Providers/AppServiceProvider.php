<?php

namespace App\Providers;

use App\Models\ProdiProfile;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['layouts.*', 'pages.*'], function ($view) {
            $view->with('prodiProfile', ProdiProfile::first());
        });
    }
}