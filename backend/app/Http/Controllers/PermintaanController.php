<?php

namespace App\Http\Controllers;

use App\Http\Requests\PermintaanRequest;
use App\Models\Permintaan;
use App\Services\PermintaanWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PermintaanController extends Controller
{
    public function __construct(private PermintaanWorkflow $workflow) {}

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Permintaan::class);

        $query = Permintaan::with(['perangkatDaerah', 'developer'])->untuk($request->user());

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return view('permintaan.index', [
            'permintaan' => $query->latest('updated_at')->paginate(10)->withQueryString(),
        ]);
    }

    public function create()
    {
        Gate::authorize('create', Permintaan::class);

        return view('permintaan.form', ['permintaan' => new Permintaan()]);
    }

    public function store(PermintaanRequest $request)
    {
        Gate::authorize('create', Permintaan::class);

        $permintaan = $this->workflow->ajukan(
            $request->user(),
            $request->safe()->only(['judul', 'jenis', 'deskripsi', 'target_tanggal']),
            $request->file('lampiran'),
        );

        return redirect()->route('permintaan.show', $permintaan)
            ->with('sukses', "Permintaan {$permintaan->nomor} berhasil diajukan.");
    }

    public function show(Permintaan $permintaan)
    {
        Gate::authorize('view', $permintaan);

        $permintaan->load(['perangkatDaerah', 'pemohon', 'developer', 'lampiran', 'riwayat.user']);

        return view('permintaan.show', compact('permintaan'));
    }

    public function edit(Permintaan $permintaan)
    {
        Gate::authorize('update', $permintaan);

        return view('permintaan.form', compact('permintaan'));
    }

    public function update(PermintaanRequest $request, Permintaan $permintaan)
    {
        Gate::authorize('update', $permintaan);

        $permintaan->update($request->safe()->only(['judul', 'jenis', 'deskripsi', 'target_tanggal']));

        if ($request->hasFile('lampiran')) {
            $this->workflow->simpanLampiran($permintaan, $request->file('lampiran'));
        }

        return redirect()->route('permintaan.show', $permintaan)
            ->with('sukses', 'Permintaan berhasil diperbarui.');
    }

    public function destroy(Permintaan $permintaan)
    {
        Gate::authorize('delete', $permintaan);

        $this->workflow->hapus($permintaan);

        return redirect()->route('permintaan.index')->with('sukses', 'Permintaan berhasil dihapus.');
    }
}
