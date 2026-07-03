<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\MlAccount;

class MercadoLivreController extends Controller
{
    public function connect()
    {
        return redirect(
            "https://auth.mercadolivre.com.br/authorization?response_type=code&client_id="
            . env('MELI_CLIENT_ID')
        );
    }

    public function callback(Request $request)
    {
        $response = Http::asForm()->post('https://api.mercadolibre.com/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => env('MELI_CLIENT_ID'),
            'client_secret' => env('MELI_CLIENT_SECRET'),
            'code' => $request->code,
            'redirect_uri' => env('MELI_REDIRECT_URI'),
        ]);

        $data = $response->json();

        $user = Http::withToken($data['access_token'])
            ->get('https://api.mercadolibre.com/users/me')
            ->json();

        MlAccount::create([
            'user_id' => $user['id'],
            'nickname' => $user['nickname'] ?? null,
            'access_token' => $data['access_token'],
            'refresh_token' => $data['refresh_token'],
            'expires_at' => now()->addSeconds($data['expires_in']),
        ]);

        return redirect('/listings');
    }

    public function syncListings()
    {
        $account = MlAccount::latest()->first();

        $response = Http::withToken($account->access_token)
            ->get("https://api.mercadolibre.com/users/me/items/search");

        $items = $response->json()['results'] ?? [];

        $listings = [];

        foreach ($items as $itemId) {
            $item = Http::withToken($account->access_token)
                ->get("https://api.mercadolibre.com/items/{$itemId}")
                ->json();

            $listings[] = $item;
        }

        return view('listings.index', compact('listings'));
    }

    public function duplicate($id)
    {
        $account = MlAccount::latest()->first();

        $item = Http::withToken($account->access_token)
            ->get("https://api.mercadolibre.com/items/{$id}")
            ->json();

        unset($item['id'], $item['permalink']);

        Http::withToken($account->access_token)
            ->post("https://api.mercadolibre.com/items", $item);

        return back();
    }
}