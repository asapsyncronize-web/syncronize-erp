<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\MlAccount;

class MercadoLivreService
{
    public function getClient()
    {
        $account = MlAccount::latest()->first();

        return Http::withToken($account->access_token);
    }

    public function getListings()
    {
        $account = MlAccount::latest()->first();

        $response = Http::withToken($account->access_token)
            ->get("https://api.mercadolibre.com/users/me/items/search");

        return $response->json();
    }

    public function getItem($itemId)
    {
        $account = MlAccount::latest()->first();

        return Http::withToken($account->access_token)
            ->get("https://api.mercadolibre.com/items/{$itemId}")
            ->json();
    }
}