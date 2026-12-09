<?php

namespace Tests\Feature;

use App\Models\Lampiran;
use App\Models\PerangkatDaerah;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('local');
    }

    private function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }

    private function dataPermintaan(array $ganti = []): array
    {
        return array_merge([
            'judul' => 'Aplikasi uji web',
            'jenis' => 'aplikasi_baru',
            'deskripsi' => str_repeat('a', 25),
            'target_tanggal' => now()->addMonth()->toDateString(),
        ], $ganti);
    }

    public function test_halaman_login_tampil(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk');
    }

    public function test_login_web_berhasil_menuju_dashboard(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'Admin#2026'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_login_web_salah_menampilkan_galat(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'salah'])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_dashboard_admin_memuat_ringkasan_per_perangkat_daerah(): void
    {
        $this->actingAs($this->user('admin'))->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Per Perangkat Daerah')
            ->assertSee('Per Prioritas');
    }

    public function test_dashboard_operator_tanpa_ringkasan_admin(): void
    {
        $this->actingAs($this->user('operator.dinas'))->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Per Perangkat Daerah');
    }

    public function test_master_data_hanya_untuk_admin(): void
    {
        $this->actingAs($this->user('operator.dinas'))->get(route('admin.pengguna.index'))->assertForbidden();
        $this->actingAs($this->user('dev1'))->get(route('admin.perangkat-daerah.index'))->assertForbidden();
        $this->actingAs($this->user('admin'))->get(route('admin.pengguna.index'))->assertOk();
        $this->actingAs($this->user('admin'))->get(route('admin.perangkat-daerah.index'))->assertOk();
    }

    public function test_data_tabel_operator_hanya_perangkat_daerahnya(): void
    {
        $op = $this->user('operator.dinas');
        $nama = $op->perangkatDaerah->nama;

        $res = $this->actingAs($op)->getJson(route('permintaan.data'))->assertOk();

        $this->assertSame(
            Permintaan::where('perangkat_daerah_id', $op->perangkat_daerah_id)->count(),
            count($res->json('data'))
        );
        foreach ($res->json('data') as $baris) {
            $this->assertSame($nama, $baris['perangkat_daerah']);
        }
    }

    public function test_data_tabel_filter_status(): void
    {
        $res = $this->actingAs($this->user('admin'))
            ->getJson(route('permintaan.data', ['status' => 'selesai']))->assertOk();

        $this->assertCount(Permintaan::where('status', 'selesai')->count(), $res->json('data'));
        foreach ($res->json('data') as $baris) {
            $this->assertSame('selesai', $baris['status']);
        }
    }

    public function test_data_tabel_status_tidak_valid_422(): void
    {
        $this->actingAs($this->user('admin'))
            ->getJson(route('permintaan.data', ['status' => 'ngawur']))->assertStatus(422);
    }

    public function test_halaman_daftar_detail_dan_form_tampil(): void
    {
        $op = $this->user('operator.dinas');
        $milik = Permintaan::where('pemohon_id', $op->id)->firstOrFail();

        $this->actingAs($op)->get(route('permintaan.index'))->assertOk();
        $this->actingAs($op)->get(route('permintaan.show', $milik))->assertOk()->assertSee($milik->nomor);
        $this->actingAs($op)->get(route('permintaan.create'))->assertOk();
    }

    public function test_form_ajukan_hanya_untuk_operator(): void
    {
        $this->actingAs($this->user('admin'))->get(route('permintaan.create'))->assertForbidden();
        $this->actingAs($this->user('dev1'))->get(route('permintaan.create'))->assertForbidden();
    }

    public function test_operator_mengajukan_permintaan_dengan_lampiran(): void
    {
        $op = $this->user('operator.dinas');
        $file = UploadedFile::fake()->create('proposal.pdf', 100);

        $this->actingAs($op)->post(route('permintaan.store'), $this->dataPermintaan(['lampiran' => $file]))
            ->assertRedirect();

        $p = Permintaan::latest('id')->firstOrFail();
        $this->assertSame('diajukan', $p->status);
        $this->assertSame($op->perangkat_daerah_id, $p->perangkat_daerah_id);
        $this->assertCount(1, $p->lampiran);
        Storage::disk('local')->assertExists($p->lampiran->first()->path);
    }

    public function test_lampiran_tipe_terlarang_ditolak(): void
    {
        $this->actingAs($this->user('operator.dinas'))
            ->post(route('permintaan.store'), $this->dataPermintaan([
                'lampiran' => UploadedFile::fake()->create('virus.exe', 10),
            ]))->assertSessionHasErrors('lampiran');
    }

    public function test_lampiran_lebih_dari_2mb_ditolak(): void
    {
        $this->actingAs($this->user('operator.dinas'))
            ->post(route('permintaan.store'), $this->dataPermintaan([
                'lampiran' => UploadedFile::fake()->create('besar.pdf', 3000),
            ]))->assertSessionHasErrors('lampiran');
    }

    public function test_unduh_lampiran_dijaga_hak_akses(): void
    {
        $this->actingAs($this->user('operator.dinas'))
            ->post(route('permintaan.store'), $this->dataPermintaan([
                'lampiran' => UploadedFile::fake()->create('proposal.pdf', 50),
            ]));

        $lampiran = Lampiran::firstOrFail();

        $this->actingAs($this->user('operator.kecamatan'))
            ->get(route('lampiran.unduh', $lampiran))->assertForbidden();

        $this->actingAs($this->user('operator.dinas'))
            ->get(route('lampiran.unduh', $lampiran))->assertOk();
    }

    public function test_output_judul_di_escape_cegah_xss(): void
    {
        $op = $this->user('operator.dinas');

        $this->actingAs($op)->post(route('permintaan.store'),
            $this->dataPermintaan(['judul' => '<script>alert(1)</script>']))->assertRedirect();

        $p = Permintaan::latest('id')->firstOrFail();

        $this->actingAs($op)->get(route('permintaan.show', $p))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_admin_membuat_pengguna_dan_password_di_hash(): void
    {
        $pdId = PerangkatDaerah::where('kode', 'DCA')->value('id');

        $this->actingAs($this->user('admin'))->post(route('admin.pengguna.store'), [
            'nama' => 'Operator Baru',
            'username' => 'baru.op',
            'password' => 'Rahasia#123',
            'peran' => 'operator',
            'perangkat_daerah_id' => $pdId,
        ])->assertRedirect(route('admin.pengguna.index'));

        $u = $this->user('baru.op');
        $this->assertNotSame('Rahasia#123', $u->password);
        $this->assertTrue(Hash::check('Rahasia#123', $u->password));
    }

    public function test_operator_wajib_punya_perangkat_daerah(): void
    {
        $this->actingAs($this->user('admin'))->post(route('admin.pengguna.store'), [
            'nama' => 'Tanpa PD',
            'username' => 'tanpa.pd',
            'password' => 'Rahasia#123',
            'peran' => 'operator',
        ])->assertSessionHasErrors('perangkat_daerah_id');
    }

    public function test_perangkat_daerah_yang_dipakai_tidak_bisa_dihapus(): void
    {
        $pd = PerangkatDaerah::where('kode', 'DCA')->firstOrFail();

        $this->actingAs($this->user('admin'))
            ->delete(route('admin.perangkat-daerah.destroy', $pd))
            ->assertSessionHas('galat');

        $this->assertDatabaseHas('perangkat_daerah', ['kode' => 'DCA']);
    }

    public function test_admin_tidak_bisa_menghapus_akunnya_sendiri(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)->delete(route('admin.pengguna.destroy', $admin))
            ->assertSessionHas('galat');

        $this->assertDatabaseHas('users', ['username' => 'admin']);
    }
}
