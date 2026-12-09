<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermintaanRequest;
use App\Models\Permintaan;
use App\Services\PermintaanWorkflow;
use App\Support\ApiFormat;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PermintaanApiController extends Controller
{
    public function __construct(private PermintaanWorkflow $workflow) {}

    // GET /api/permintaan?status=&page=&per_page=
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Permintaan::class);

        $data = $request->validate([
            'status' => ['nullable', Rule::in(PermintaanWorkflow::STATUS)],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = Permintaan::with('perangkatDaerah')->untuk($request->user());

        if (! empty($data['status'])) {
            $query->where('status', $data['status']);
        }

        $hasil = $query->orderByDesc('updated_at')->orderByDesc('id')
            ->paginate((int) ($data['per_page'] ?? 10));

        return ApiResponse::sukses(
            'Data permintaan berhasil diambil',
            $hasil->getCollection()->map(fn ($p) => ApiFormat::ringkas($p))->values(),
            [
                'page' => $hasil->currentPage(),
                'per_page' => $hasil->perPage(),
                'total' => $hasil->total(),
                'last_page' => $hasil->lastPage(),
            ],
        );
    }

    // GET /api/permintaan/{id}
    public function show(Permintaan $permintaan)
    {
        Gate::authorize('view', $permintaan); // PD lain / bukan tugas -> 403

        return ApiResponse::sukses('Detail permintaan berhasil diambil', ApiFormat::detail($permintaan));
    }

    // ---- Endpoint tambahan (nilai tambah) ----

    // POST /api/permintaan  (operator; multipart bila ada lampiran)
    public function store(PermintaanRequest $request)
    {
        Gate::authorize('create', Permintaan::class);

        $permintaan = $this->workflow->ajukan(
            $request->user(),
            $request->safe()->only(['judul', 'jenis', 'deskripsi', 'target_tanggal']),
            $request->file('lampiran'),
        );

        return ApiResponse::sukses('Permintaan berhasil diajukan', ApiFormat::detail($permintaan), null, 201);
    }

    // PATCH /api/permintaan/{id}/status
    public function ubahStatus(Request $request, Permintaan $permintaan)
    {
        Gate::authorize('view', $permintaan);

        $data = $request->validate([
            'status' => ['required', Rule::in(PermintaanWorkflow::STATUS)],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'prioritas' => ['nullable', Rule::in(PermintaanWorkflow::PRIORITAS)],
            'developer_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        // WorkflowException (403/422) ditangkap handler global di bootstrap/app.php
        $p = $this->workflow->ubahStatus($permintaan, $request->user(), $data['status'], $data);

        return ApiResponse::sukses('Status permintaan berhasil diubah', ApiFormat::detail($p));
    }

    // POST /api/permintaan/{id}/catatan
    public function catatan(Request $request, Permintaan $permintaan)
    {
        Gate::authorize('view', $permintaan);

        $data = $request->validate(['catatan' => ['required', 'string', 'max:1000']]);

        $this->workflow->tambahCatatan($permintaan, $request->user(), $data['catatan']);

        return ApiResponse::sukses('Catatan progres ditambahkan', ApiFormat::detail($permintaan->fresh()));
    }
}
