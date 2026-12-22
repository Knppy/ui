<?php

declare(strict_types=1);

namespace Knppy\Ui\Tests;

use Knppy\Ui\UiServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Workbench\App\RegistryComponents;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            UiServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        RegistryComponents::register($app['view']);

        // The commands are tested against a (faked) remote registry.
        $app['config']->set('ui.registries', ['@knppy' => 'https://ui.knppy.com/r/{name}.json']);
    }
}
