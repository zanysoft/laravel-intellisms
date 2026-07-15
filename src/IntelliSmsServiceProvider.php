<?php

declare(strict_types=1);

namespace ZanySoft\LaravelIntelliSms;

use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\ServiceProvider;

class IntelliSmsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/intellisms.php' => config_path('intellisms.php'),
        ], 'intellisms-config');
    }

    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/intellisms.php',
            'intellisms'
        );

        $this->app->bind('intellisms', function ($app) {
            return new IntelliSmsService();
        });

        $this->app->afterResolving(ChannelManager::class, function (ChannelManager $manager) {
            $manager->extend('intellisms', fn () => new IntelliSmsChannel());
        });
    }
}
