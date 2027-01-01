<?php

namespace LaveroAdmin\Admin\Reporter;

use Illuminate\Support\ServiceProvider;

class ReporterServiceProvider extends ServiceProvider
{
    /**
     * {@inheritdoc}
     */
    public function boot()
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'lavero-admin-reporter');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'lavero-admin-reporter');
        $this->loadUnpublishedMigrations(__DIR__.'/../database/migrations');

        $this->registerPublishing();

        Reporter::boot();
    }

    /**
     * Register publishable resources for safe customization.
     *
     * @return void
     */
    protected function registerPublishing()
    {
        $langPath = function_exists('lang_path')
            ? lang_path('vendor/lavero-admin-reporter')
            : resource_path('lang/vendor/lavero-admin-reporter');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/lavero-admin-reporter'),
        ], 'lavero-admin-reporter-views');

        $this->publishes([
            __DIR__.'/../resources/lang' => $langPath,
        ], 'lavero-admin-reporter-lang');

        $this->publishes([
            __DIR__.'/../resources/assets/' => public_path('vendor/lavero-admin-reporter'),
        ], ['lavero-admin-reporter-assets', 'lavero-admin-reporter']);

        $this->publishes([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'lavero-admin-reporter-migrations');
    }

    /**
     * Register package migrations that have not been published to the application.
     *
     * @param string $directory Absolute path to the package migrations directory.
     *
     * @return void
     */
    protected function loadUnpublishedMigrations($directory)
    {
        $this->callAfterResolving('migrator', static function ($migrator) use ($directory) {
            foreach (glob($directory.'/*.php') ?: [] as $file) {
                if (!file_exists(database_path('migrations/'.basename($file)))) {
                    $migrator->path($file);
                }
            }
        });
    }
}
