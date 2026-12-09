<?php

namespace App\Http\Controllers;

use App\Exceptions\WorkflowException;
use App\Models\Permintaan;
use App\Services\PermintaanWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StatusPermintaanController extends Controller
{
    public function __construct(private PermintaanWorkflow $workflow) {}

    // PATCH /permintaan/{id}/status  (form biasa maupun AJAX/Fetch)
    public function update(Request $request, Permintaan $permintaan)
    {
        Gate::authorize('view', $permintaan); // yang tak boleh melihat, tak boleh mengubah

        $data = $request->validate([
            'status' => ['required', Rule::in(PermintaanWorkflow::STATUS)],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'prioritas' => ['nullable', Rule::in(PermintaanWorkflow::PRIORITAS)],
            'developer_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        try {
            $this->workflow->ubahStatus($permintaan, $request->user(), $data['status'], $data);
        } catch (WorkflowException $e) {
            return $this->galat($request, $e);
        }

        return $this->berhasil($request, 'Status permintaan berhasil diubah.');
    }

    // POST /permintaan/{id}/catatan  (catatan progres developer)
    public function catatan(Request $request, Permintaan $permintaan)
    {
        Gate::authorize('view', $permintaan);

        $data = $request->validate(
            ['catatan' => ['required', 'string', 'max:1000']],
            ['catatan.required' => 'Catatan progres wajib diisi.'],
        );

        try {
            $this->workflow->tambahCatatan($permintaan, $request->user(), $data['catatan']);
        } catch (WorkflowException $e) {
            return $this->galat($request, $e);
        }

        return $this->berhasil($request, 'Catatan progres ditambahkan.');
    }

    private function galat(Request $request, WorkflowException $e)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => $e->errors,
            ], $e->httpStatus);
        }

        abort_if($e->httpStatus === 403, 403, $e->getMessage());

        return back()->withInput()->withErrors($e->errors ?: ['status' => $e->getMessage()]);
    }

    private function berhasil(Request $request, string $pesan)
    {
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $pesan]);
        }

        return back()->with('sukses', $pesan);
    }
}
