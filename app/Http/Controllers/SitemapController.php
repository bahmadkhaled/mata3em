<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Tenant\QrCode;
use Illuminate\Http\Response;
class SitemapController extends Controller
{
    public function index(): Response
    {
        $tenants = Tenant::query()
            ->where('is_active', true)
            ->with('domains')
            ->get();

        $urls = [];

        foreach ($tenants as $tenant) {
            $domain = $tenant->domains->first()?->domain;
            if (! $domain) {
                continue;
            }

            $token = null;

            $tenant->run(function () use (&$token) {
                $token = QrCode::query()->orderBy('id')->value('token');
            });

            if (! $token) {
                continue;
            }

            $urls[] = [
                'loc' => 'https://'.$domain.'/m/'.$token,
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
