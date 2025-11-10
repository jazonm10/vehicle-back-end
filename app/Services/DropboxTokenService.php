<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class DropboxTokenService
{
    public static function getAccessToken()
    {
        return Cache::remember('dropbox_access_token', 55 * 60, function () {
            $response = Http::asForm()
                ->withBasicAuth(config('filesystems.disks.dropbox.app_key'), config('filesystems.disks.dropbox.app_secret'))
                ->post('https://api.dropboxapi.com/oauth2/token', [
                    'grant_type' => 'refresh_token',
                    'refresh_token' => config('filesystems.disks.dropbox.refresh_token'),
                ]);

            if ($response->failed()) {
                throw new \Exception('Failed to refresh Dropbox token: ' . $response->body());
            }

            return $response->json()['access_token'];
        });
    }
}
