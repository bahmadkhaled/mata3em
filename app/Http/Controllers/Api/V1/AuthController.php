<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TenantSummaryResource;
use App\Http\Resources\UserResource;
use App\Http\Responses\ApiResponse;
use App\Models\Tenant\PersonalAccessToken;
use App\Models\Tenant\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['required', 'string', 'max:255'],
        ]);

        $user = User::query()->where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return ApiResponse::error('Invalid credentials', [], 401);
        }

        if (! $user->hasVerifiedEmail()) {
            return ApiResponse::error('Email not verified. Check your inbox.', [], 403);
        }

        $user->tokens()->where('name', $validated['device_name'])->delete();

        $token = $user->createToken($validated['device_name'])->plainTextToken;

        $tenant = tenant();
        $tenant?->loadMissing('plan');

        return ApiResponse::success([
            'token' => $token,
            'user' => new UserResource($user),
            'tenant' => new TenantSummaryResource($tenant),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        if ($plain = $request->bearerToken()) {
            PersonalAccessToken::findToken($plain)?->delete();
        }

        return ApiResponse::success(null, 'Logged out');
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $tenant = tenant();
        $tenant?->loadMissing('plan');

        return ApiResponse::success([
            'user' => new UserResource($user),
            'tenant' => new TenantSummaryResource($tenant),
        ]);
    }
}
