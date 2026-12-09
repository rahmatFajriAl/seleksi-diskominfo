<?php

namespace App\Http\Controllers;

use App\Http\Requests\PermintaanRequest;
use App\Models\Permintaan;
use App\Models\User;
use App\Services\PermintaanWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PermintaanController extends Controller
{
    public function __construct(private PermintaanWorkflow $workflow) {}

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Permintaan::class);

        return view('permintaan.index', [
            'statusAwal' => in_array($request->query('status'), PermintaanWorkflow::STATUS, true)
                ? $request->query('status') : '',
        ]);
    }

    // GET /permintaan/data  -> sumber data tabel (DataTables via AJAX), difilter sesuai peran
    public function data(Request $request)
    {
        Gate::authorize('viewAny', Permintaan::class);

        $query = Permintaan::with(['perangkatDaerah', 'developer'])->untuk($request->user());

        if (in_array($request->query('status'), PermintaanWorkflow::STATUS, true)) {
            $query->where('status', $request->query('status'));
        }

        $baris = $query->orderByDesc('updated_at')->orderByDesc('id')->get()->map(fn (Permintaan $p) => [
            'nomor' => $p->nomor,
            'judul' => $p->judul,
            'jenis' => $p->jenis,
            'perangkat_daerah' => $p->perangkatDaerah?->nama,
            'status' => $p->status,
            'prioritas' => $p->prioritas,
            'developer' => $p->developer?->nama,
            'target_tanggal' => $p->target_tanggal?->toDateString(),
            'updated_at' => $p->updated_at?->format('Y-m-d H:i'),
            'url' => route('permintaan.show', $p),
        ]);

        return response()->json(['data' => $baris]);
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

    public function show(Request $request, Permintaan $permintaan)
    {
        Gate::authorize('view', $permintaan);

        $permintaan->load(['perangkatDaerah', 'pemohon', 'developer', 'lampiran', 'riwayat.user']);

        return view('permintaan.show', [
            'permintaan' => $permintaan,
            // daftar developer hanya diperlukan admin (form penugasan)
            'developers' => $request->user()->isAdmin()
                ? User::where('peran', 'developer')->orderBy('nama')->get()
                : collect(),
        ]);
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
