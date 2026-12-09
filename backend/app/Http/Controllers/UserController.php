<?php

namespace App\Http\Controllers;

use App\Models\PerangkatDaerah;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Master data pengguna (khusus admin, dijaga middleware peran:admin di routes). */
class UserController extends Controller
{
    public function index()
    {
        return view('admin.pengguna.index', [
            'data' => User::with('perangkatDaerah')->orderBy('nama')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.pengguna.form', [
            'pengguna' => new User(),
            'daftarPd' => PerangkatDaerah::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function store(Request $request)
    {
        User::create($this->validasi($request)); // password di-hash otomatis oleh cast 'hashed'

        return redirect()->route('admin.pengguna.index')->with('sukses', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        return view('admin.pengguna.form', [
            'pengguna' => $pengguna,
            'daftarPd' => PerangkatDaerah::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function update(Request $request, User $pengguna)
    {
        $data = $this->validasi($request, $pengguna);

        // cegah admin mengunci dirinya sendiri
        if ($pengguna->id === $request->user()->id && $data['peran'] !== $pengguna->peran) {
            return back()->withInput()->with('galat', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']); // kosong = tidak ganti password
        }

        $pengguna->update($data);

        return redirect()->route('admin.pengguna.index')->with('sukses', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $pengguna)
    {
        if ($pengguna->id === $request->user()->id) {
            return back()->with('galat', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $dipakai = $pengguna->permintaanDiajukan()->exists()
            || $pengguna->permintaanDitugaskan()->exists()
            || RiwayatStatus::where('user_id', $pengguna->id)->exists();

        if ($dipakai) {
            return back()->with('galat', 'Pengguna tidak dapat dihapus karena sudah tercatat di permintaan atau riwayat status.');
        }

        $pengguna->delete();

        return redirect()->route('admin.pengguna.index')->with('sukses', 'Pengguna berhasil dihapus.');
    }

    private function validasi(Request $request, ?User $pengguna = null): array
    {
        $id = $pengguna?->id;

        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/', Rule::unique('users', 'username')->ignore($id)],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($id)],
            'password' => [$id ? 'nullable' : 'required', 'string', 'min:8'],
            'peran' => ['required', Rule::in(['admin', 'developer', 'operator'])],
            'perangkat_daerah_id' => [
                Rule::requiredIf($request->input('peran') === 'operator'),
                'nullable', 'integer', 'exists:perangkat_daerah,id',
            ],
        ]);
    }
}
