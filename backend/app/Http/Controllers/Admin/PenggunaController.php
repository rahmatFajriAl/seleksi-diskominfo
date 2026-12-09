<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PerangkatDaerah;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Data master pengguna. Rute dibatasi middleware peran:admin di routes/web.php. */
class PenggunaController extends Controller
{
    public function index()
    {
        return view('admin.pengguna.index', [
            'pengguna' => User::with('perangkatDaerah')->orderBy('peran')->orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.pengguna.form', [
            'pengguna' => new User(),
            'perangkatDaerah' => PerangkatDaerah::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        User::create($data);

        return redirect()->route('admin.pengguna.index')->with('sukses', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.pengguna.form', [
            'pengguna' => $user,
            'perangkatDaerah' => PerangkatDaerah::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validasi($request, $user);

        if (empty($data['password'])) {
            unset($data['password']); // kosong = password tidak diganti
        } else {
            $user->tokens()->delete(); // password berubah -> token API lama dicabut
        }

        $user->update($data);

        return redirect()->route('admin.pengguna.index')->with('sukses', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['hapus' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        // FK memakai RESTRICT: pengguna yang sudah punya jejak tidak boleh dihapus (riwayat harus utuh)
        $punyaJejak = $user->permintaanDiajukan()->exists()
            || $user->permintaanDitugaskan()->exists()
            || RiwayatStatus::where('user_id', $user->id)->exists();

        if ($punyaJejak) {
            return back()->withErrors(['hapus' => "Pengguna {$user->nama} tidak dapat dihapus karena sudah tercatat pada permintaan atau riwayat status."]);
        }

        $user->tokens()->delete();
        $user->delete();

        return redirect()->route('admin.pengguna.index')->with('sukses', 'Pengguna berhasil dihapus.');
    }

    private function validasi(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/', Rule::unique('users', 'username')->ignore($user)],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'max:100'],
            'peran' => ['required', Rule::in(['admin', 'developer', 'operator'])],
            // operator wajib terikat ke satu perangkat daerah; peran lain boleh kosong
            'perangkat_daerah_id' => ['nullable', 'required_if:peran,operator', 'integer', 'exists:perangkat_daerah,id'],
        ]);
    }
}
