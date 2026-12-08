<?php

namespace Netfrank\LaravelApiScaffold;

use FilesystemIterator;
use Illuminate\Support\ServiceProvider;

final class ScaffoldServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $routes = $this->app->basePath('routes/api-auth.php');

        if (is_file($routes)) {
            $this->loadRoutesFrom($routes);
        }

        if (! $this->app->runningInConsole()) {
            return;
        }

        $paths = [];

        foreach (new FilesystemIterator(__DIR__.'/../stubs') as $entry) {
            if ($entry->getFilename() === '.gitkeep') {
                continue;
            }

            $paths[$entry->getPathname()] = $this->app->basePath($entry->getFilename());
        }

        $this->publishes($paths, 'api-scaffold');
    }
}
