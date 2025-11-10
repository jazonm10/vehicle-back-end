<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Http;


class DropBoxController extends Controller
{
    public function redirectToDropbox()
    {
        $query = http_build_query([
            'client_id' => config('services.dropbox.client_id'),
            'redirect_uri' => config('services.dropbox.redirect'),
            'response_type' => 'code',
            'token_access_type' => 'offline', // Required to get refresh_token
        ]);

        return redirect("https://www.dropbox.com/oauth2/authorize?$query");
    }

    public function handleDropboxCallback(Request $request)
    {
        // return [
        //     'grant_type' => 'authorization_code',
        //     'client_id' => config('services.dropbox.client_id'),
        //     'client_secret' => config('services.dropbox.client_secret'),
        //     'redirect_uri' => config('services.dropbox.redirect'),
        // ];
        $response = Http::asForm()->post('https://api.dropboxapi.com/oauth2/token', [
            'code' => $request->code,
            'grant_type' => 'authorization_code',
            'client_id' => config('services.dropbox.client_id'),
            'client_secret' => config('services.dropbox.client_secret'),
            'redirect_uri' => config('services.dropbox.redirect'),
        ]);

        $tokens = $response->json();

        // ⚠️ Store the refresh_token securely
        $refreshToken = $tokens['refresh_token'];

        // For dev: put it in .env, but for prod: encrypt/store in DB
        // You could write a custom command to update .env or store in settings table

        return response()->json($tokens); // Just to confirm it worked
    }

}
