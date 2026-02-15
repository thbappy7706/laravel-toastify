<?php

namespace Toastify\Laravel;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use Toastify\Laravel\Livewire\ToastContainer;

class ToastifyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Publish config
        $this->publishes([
            __DIR__.'/../config/toastify.php' => config_path('toastify.php'),
        ], 'toastify-config');

        // Publish views
        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/toastify'),
        ], 'toastify-views');

        // Publish assets
        $this->publishes([
            __DIR__.'/../resources/css' => public_path('vendor/toastify/css'),
            __DIR__.'/../resources/js' => public_path('vendor/toastify/js'),
        ], 'toastify-assets');

        // Load views
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'toastify');

        // Register Livewire component
        Livewire::component('toastify-container', ToastContainer::class);

        // Register Blade directives
        Blade::directive('toastify', function () {
            return "<?php echo view('toastify::container')->render(); ?>";
        });

        // Register Blade component
        Blade::component('toastify::components.toast', 'toast');
    }

    public function register(): void
    {
        // Merge config
        $this->mergeConfigFrom(
            __DIR__.'/../config/toastify.php',
            'toastify'
        );

        // Register singleton
        $this->app->singleton('toastify', function ($app) {
            return new Toastify();
        });
    }
}
