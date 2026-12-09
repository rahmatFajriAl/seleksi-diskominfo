<?php

namespace App\Http\Controllers;

use App\Models\PerangkatDaerah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Master data perangkat daerah (khusus admin, dijaga middleware peran:admin di routes). */
class PerangkatDaerahController extends Controller
{
    public function index()
    {
        return view('admin.perangkat-daerah.index', [
            'data' => PerangkatDaerah::withCount(['users', 'permintaan'])->orderBy('nama')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.perangkat-daerah.form', ['pd' => new PerangkatDaerah()]);
    }

    public function store(Request $request)
    {
        PerangkatDaerah::create($this->validasi($request));

        return redirect()->route('admin.perangkat-daerah.index')
            ->with('sukses', 'Perangkat daerah berhasil ditambahkan.');
    }

    public function edit(PerangkatDaerah $perangkatDaerah)
    {
        return view('admin.perangkat-daerah.form', ['pd' => $perangkatDaerah]);
    }

    public function update(Request $request, PerangkatDaerah $perangkatDaerah)
    {
        $perangkatDaerah->update($this->validasi($request, $perangkatDaerah));

        return redirect()->route('admin.perangkat-daerah.index')
            ->with('sukses', 'Perangkat daerah berhasil diperbarui.');
    }

    public function destroy(PerangkatDaerah $perangkatDaerah)
    {
        if ($perangkatDaerah->users()->exists() || $perangkatDaerah->permintaan()->exists()) {
            return back()->with('galat', 'Perangkat daerah tidak dapat dihapus karena masih dipakai pengguna atau permintaan.');
        }

        $perangkatDaerah->delete();

        return redirect()->route('admin.perangkat-daerah.index')
            ->with('sukses', 'Perangkat daerah berhasil dihapus.');
    }

    private function validasi(Request $request, ?PerangkatDaerah $pd = null): array
    {
        $request->merge(['kode' => strtoupper(trim((string) $request->input('kode')))]);

        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kode' => ['required', 'string', 'max:20', 'alpha_dash', Rule::unique('perangkat_daerah', 'kode')->ignore($pd?->id)],
            'jenis' => ['required', Rule::in(['dinas', 'badan', 'kecamatan'])],
        ]);
    }
}
