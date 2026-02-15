<?php

namespace Toastify\Laravel\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Toastify\Laravel\ToastifyServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app): array
    {
        return [
            ToastifyServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'Toastify' => \Toastify\Laravel\Facades\Toastify::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        // Setup default environment for testing
        $app['config']->set('toastify.position', 'top-right');
        $app['config']->set('toastify.transition', 'bounce');
        $app['config']->set('toastify.autoClose', 5000);
    }
}
