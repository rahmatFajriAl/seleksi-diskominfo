<?php

namespace App\Http\Controllers;

use App\Http\Requests\PermintaanRequest;
use App\Models\Permintaan;
use App\Models\User;
use App\Services\PermintaanWorkflow;
use App\Support\Tampilan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PermintaanController extends Controller
{
    public function __construct(private PermintaanWorkflow $workflow) {}

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Permintaan::class);

        $status = $request->query('status');

        return view('permintaan.index', [
            'daftarStatus' => PermintaanWorkflow::STATUS,
            'statusAwal' => in_array($status, PermintaanWorkflow::STATUS, true) ? $status : '',
        ]);
    }

    /** Sumber data DataTables (AJAX). Selalu dibatasi scope untuk() sesuai peran. */
    public function data(Request $request)
    {
        Gate::authorize('viewAny', Permintaan::class);

        $request->validate(['status' => ['nullable', Rule::in(PermintaanWorkflow::STATUS)]]);

        $baris = Permintaan::with(['perangkatDaerah', 'developer'])
            ->untuk($request->user())
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->orderByDesc('updated_at')
            ->limit(1000)
            ->get()
            ->map(fn (Permintaan $p) => [
                'id' => $p->id,
                'url' => route('permintaan.show', $p),
                'nomor' => $p->nomor,
                'judul' => $p->judul,
                'jenis' => Tampilan::jenis($p->jenis),
                'perangkat_daerah' => $p->perangkatDaerah->nama,
                'prioritas' => $p->prioritas,
                'prioritas_label' => $p->prioritas ? Tampilan::prioritasLabel($p->prioritas) : null,
                'prioritas_warna' => Tampilan::prioritasWarna($p->prioritas),
                'status' => $p->status,
                'status_label' => Tampilan::statusLabel($p->status),
                'status_warna' => Tampilan::statusWarna($p->status),
                'developer' => $p->developer?->nama,
                'target' => $p->target_tanggal->toDateString(),
                'target_tampil' => $p->target_tanggal->translatedFormat('d M Y'),
                'diperbarui' => $p->updated_at->toIso8601String(),
                'diperbarui_tampil' => $p->updated_at->translatedFormat('d M Y H:i'),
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

    public function show(Permintaan $permintaan)
    {
        Gate::authorize('view', $permintaan);

        $permintaan->load(['perangkatDaerah', 'pemohon', 'developer', 'lampiran', 'riwayat.user']);

        $developers = User::where('peran', 'developer')->orderBy('nama')->get(['id', 'nama']);

        return view('permintaan.show', compact('permintaan', 'developers'));
    }

    public function edit(Permintaan $permintaan)
    {
        Gate::authorize('update', $permintaan);

        $permintaan->load('lampiran');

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
