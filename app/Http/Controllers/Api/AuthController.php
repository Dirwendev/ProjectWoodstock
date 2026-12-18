<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\MemeriksaAkun;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use MemeriksaAkun;

    /** Token berlaku 30 hari; setelah itu pengguna masuk lagi. */
    private const MASA_TOKEN = 30;

    public function login(Request $request): JsonResponse
    {
        $this->periksaLogin($request, fn (array $akun) => Auth::guard('web')->validate($akun));

        return $this->denganToken(Auth::guard('web')->getLastAttempted());
    }

    public function daftar(Request $request): JsonResponse
    {
        return $this->denganToken($this->buatAkun($request), 201);
    }

    public function logout(Request $request): Response
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }

    private function denganToken(User $user, int $status = 200): JsonResponse
    {
        return response()->json([
            'token' => $user->createToken('android', ['*'], now()->addDays(self::MASA_TOKEN))->plainTextToken,
            'user' => $user->only('id', 'name', 'email'),
        ], $status);
    }
}
