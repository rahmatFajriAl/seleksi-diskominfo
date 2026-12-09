<?php

use App\Exceptions\WorkflowException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'peran' => \App\Http\Middleware\PastikanPeran::class,
        ]);

        // API tidak pernah dialihkan ke halaman login (harus 401 JSON)
        $middleware->redirectGuestsTo(
            fn (Request $request) => $request->is('api/*') ? null : route('login')
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, Throwable $e) => $request->is('api/*') || $request->expectsJson()
        );

        $json = function (string $pesan, int $status, array $errors = []) {
            $isi = ['success' => false, 'message' => $pesan];
            if ($errors) {
                $isi['errors'] = $errors;
            }

            return response()->json($isi, $status);
        };

        // Urutan penting: yang spesifik dulu, Throwable (500) paling akhir.

        // 401: token tidak ada / salah / kedaluwarsa
        $exceptions->render(function (AuthenticationException $e, Request $request) use ($json) {
            if ($request->is('api/*')) {
                return $json('Token tidak ada, salah, atau kedaluwarsa.', 401);
            }
        });

        // 422: validasi input gagal, rincian per field di "errors"
        $exceptions->render(function (ValidationException $e, Request $request) use ($json) {
            if ($request->is('api/*')) {
                return $json('Validasi input gagal.', 422, $e->errors());
            }
        });

        // 403/422 dari aturan bisnis (perpindahan status, dll.)
        $exceptions->render(function (WorkflowException $e, Request $request) use ($json) {
            if ($request->is('api/*')) {
                return $json($e->getMessage(), $e->httpStatus, $e->errors);
            }
        });

        // 403 (policy/gate), 404 (data/route tidak ada), 405, 429, dll.
        $exceptions->render(function (HttpException $e, Request $request) use ($json) {
            if (! $request->is('api/*')) {
                return null;
            }

            $status = $e->getStatusCode();
            $pesan = match (true) {
                $status === 401 => 'Token tidak ada, salah, atau kedaluwarsa.',
                $status === 403 => in_array($e->getMessage(), ['', 'This action is unauthorized.'], true)
                    ? 'Anda tidak berhak mengakses data ini.'
                    : $e->getMessage(),
                $status === 404 => 'Data tidak ditemukan.',
                $status === 405 => 'Metode HTTP tidak diizinkan untuk alamat ini.',
                $status === 429 => 'Terlalu banyak permintaan. Coba lagi sebentar lagi.',
                default => 'Permintaan tidak dapat diproses.',
            };

            return $json($pesan, $status);
        });

        // 500: pesan umum, TANPA stack trace (detail hanya di storage/logs/laravel.log)
        $exceptions->render(function (Throwable $e, Request $request) use ($json) {
            if ($request->is('api/*')) {
                return $json('Terjadi kesalahan pada server.', 500);
            }
        });
    })->create();
