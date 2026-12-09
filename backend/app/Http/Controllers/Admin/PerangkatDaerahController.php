<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PerangkatDaerah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Data master perangkat daerah. Rute dibatasi middleware peran:admin di routes/web.php. */
class PerangkatDaerahController extends Controller
{
    public function index()
    {
        return view('admin.perangkat-daerah.index', [
            'daftar' => PerangkatDaerah::withCount(['users', 'permintaan'])->orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.perangkat-daerah.form', ['pd' => new PerangkatDaerah()]);
    }

    public function store(Request $request)
    {
        PerangkatDaerah::create($this->validasi($request));

        return redirect()->route('admin.perangkat-daerah.index')->with('sukses', 'Perangkat daerah berhasil ditambahkan.');
    }

    public function edit(PerangkatDaerah $perangkatDaerah)
    {
        return view('admin.perangkat-daerah.form', ['pd' => $perangkatDaerah]);
    }

    public function update(Request $request, PerangkatDaerah $perangkatDaerah)
    {
        $perangkatDaerah->update($this->validasi($request, $perangkatDaerah));

        return redirect()->route('admin.perangkat-daerah.index')->with('sukses', 'Perangkat daerah berhasil diperbarui.');
    }

    public function destroy(PerangkatDaerah $perangkatDaerah)
    {
        if ($perangkatDaerah->users()->exists() || $perangkatDaerah->permintaan()->exists()) {
            return back()->withErrors(['hapus' => "{$perangkatDaerah->nama} tidak dapat dihapus karena masih dipakai pengguna atau permintaan."]);
        }

        $perangkatDaerah->delete();

        return redirect()->route('admin.perangkat-daerah.index')->with('sukses', 'Perangkat daerah berhasil dihapus.');
    }

    private function validasi(Request $request, ?PerangkatDaerah $pd = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kode' => ['required', 'string', 'max:20', 'alpha_dash', Rule::unique('perangkat_daerah', 'kode')->ignore($pd)],
            'jenis' => ['required', Rule::in(['dinas', 'badan', 'kecamatan'])],
        ]);
    }
}
