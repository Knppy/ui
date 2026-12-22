<?php

declare(strict_types=1);

namespace Knppy\Ui;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\ComponentAttributeBag;
use Knppy\Ui\Console\Commands\AddCommand;
use Knppy\Ui\Console\Commands\InstallCommand;
use Knppy\Ui\Console\Commands\ListCommand;
use Knppy\Ui\Registry\Registry;
use Psr\SimpleCache\CacheInterface;
use TalesFromADev\TailwindMerge\TailwindMerge;

class UiServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/ui.php', 'ui');

        $this->app->singleton(ClassBuilder::class);
        $this->app->singleton(TailwindMerge::class, fn () => new TailwindMerge(
            // Leave out empty options, so the precompiled default class map is used.
            array_filter(config('ui.twMerge', [])),
            $this->getCacheStore(),
        ));

        $this->app->singleton(Ui::class);

        $this->app->singleton(Registry::class, function () {
            $bundled = ['@knppy' => __DIR__.'/../registry/r'];

            return new Registry(
                registries: [...$bundled, ...array_filter(config('ui.registries', []))],
                default: config('ui.default_registry', '@knppy'),
                fallbacks: config('ui.fallback', true) ? $bundled : [],
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->bootAttributesBagMacros();

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/ui.php' => config_path('ui.php'),
        ], ['ui', 'ui-config']);

        $this->commands([
            AddCommand::class,
            InstallCommand::class,
            ListCommand::class,
        ]);
    }

    /**
     * Boot attributes bag macro's
     */
    private function bootAttributesBagMacros(): void
    {
        ComponentAttributeBag::macro('twMerge', function (...$args): ComponentAttributeBag {
            /** @var ComponentAttributeBag $this */
            $this->offsetSet('class', resolve(TailwindMerge::class)
                ->merge(array_values($args), $this->get('class', '')));

            return $this;
        });
    }

    /**
     * Get the persistent cache store for merged classes, if one is configured.
     */
    private function getCacheStore(): ?CacheInterface
    {
        $store = config('ui.cache_store');

        return $store === null ? null : Cache::store($store);
    }
}
