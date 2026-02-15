<?php

namespace Toastify\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Toastify\Laravel\Toastify success(string $message, array $options = [])
 * @method static \Toastify\Laravel\Toastify error(string $message, array $options = [])
 * @method static \Toastify\Laravel\Toastify warning(string $message, array $options = [])
 * @method static \Toastify\Laravel\Toastify info(string $message, array $options = [])
 * @method static \Toastify\Laravel\Toastify default(string $message, array $options = [])
 * @method static \Toastify\Laravel\Toastify add(string $type, string $message, array $options = [])
 * @method static array getToasts()
 * @method static void clear()
 *
 * @see \Toastify\Laravel\Toastify
 */
class Toastify extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'toastify';
    }
}
