<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\Filesystem;
use Spatie\Dropbox\Client as DropboxClient;
use Spatie\FlysystemDropbox\DropboxAdapter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Storage::extend('dropbox', function ($app, array $config) {
            $token = \App\Services\DropboxTokenService::getAccessToken();

            $client = new \Spatie\Dropbox\Client($token);
            $adapter = new \Spatie\FlysystemDropbox\DropboxAdapter($client);

            return new \Illuminate\Filesystem\FilesystemAdapter(
                new \League\Flysystem\Filesystem($adapter, $config),
                $adapter,
                $config
            );

            // $client = new DropboxClient($config['authorization_token']);
            // $adapter = new DropboxAdapter($client);

            // $root = $config['root'] ?? '/laravel_media';

            // $adapter = new DropboxAdapter($client, $root);

            // return new FilesystemAdapter(
            //     new Filesystem($adapter, $config),
            //     $adapter,
            //     $config
            // );
        });
    }
}
