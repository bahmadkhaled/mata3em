<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Stancl\Tenancy\Database\Models\Domain;

class DomainCheckController extends Controller
{
    public function __invoke(Request $request)
    {
        $domain = strtolower(trim((string) $request->query('domain', '')));

        if ($domain === '') {
            return response()->json(['allowed' => false], 404);
        }

        $exists = Domain::query()->where('domain', $domain)->exists();

        return $exists
            ? response()->json(['allowed' => true])
            : response()->json(['allowed' => false], 404);
    }
}
