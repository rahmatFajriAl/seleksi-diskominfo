<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

/** Format respons seragam sesuai Bagian 4.2 soal. */
class ApiResponse
{
    public static function sukses(string $pesan, mixed $data = null, ?array $meta = null, int $status = 200): JsonResponse
    {
        $isi = ['success' => true, 'message' => $pesan, 'data' => $data];

        if ($meta !== null) {
            $isi['meta'] = $meta;
        }

        return response()->json($isi, $status);
    }

    public static function galat(string $pesan, int $status, array $errors = []): JsonResponse
    {
        $isi = ['success' => false, 'message' => $pesan];

        if ($errors) {
            $isi['errors'] = $errors;
        }

        return response()->json($isi, $status);
    }
}
