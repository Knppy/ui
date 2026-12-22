<?php

namespace Workbench\App\Providers;

use Illuminate\Support\ServiceProvider;
use Workbench\App\RegistryComponents;

class WorkbenchServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $view = $this->app->make('view');
        $view->getFinder()->addLocation(dirname(__DIR__, 3).'/workbench/resources/views');

        RegistryComponents::register($view);
    }
}
