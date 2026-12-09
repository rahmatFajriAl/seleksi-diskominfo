<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ApiFormat;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthApiController extends Controller
{
    // POST /api/login
    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required_without:email', 'nullable', 'string', 'max:150'],
            'email' => ['required_without:username', 'nullable', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ], [
            'username.required_without' => 'Username atau email wajib diisi.',
            'email.required_without' => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $identitas = $data['username'] ?? $data['email'] ?? null;

        $user = User::where('username', $identitas)->orWhere('email', $identitas)->first();

        // pesan sama untuk "user tidak ada" dan "password salah" agar akun tidak bisa ditebak
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return ApiResponse::galat('Username atau password salah.', 401);
        }

        $token = $user->createToken('mobile', ['*'], now()->addDays(7));

        return ApiResponse::sukses('Login berhasil', [
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $token->accessToken->expires_at?->toIso8601String(),
            'user' => ApiFormat::user($user),
        ]);
    }

    // POST /api/logout  -> mencabut token yang sedang dipakai saja
    public function logout(Request $request)
    {
        $token = $request->user()->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return ApiResponse::sukses('Logout berhasil');
    }

    // GET /api/me
    public function me(Request $request)
    {
        return ApiResponse::sukses('Data pengguna berhasil diambil', ApiFormat::user($request->user()));
    }
}
