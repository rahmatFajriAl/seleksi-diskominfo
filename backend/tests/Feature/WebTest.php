<?php

namespace Tests\Feature;

use App\Models\PerangkatDaerah;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** Menguji halaman web: login, dashboard, tabel (AJAX), detail, dan data master admin. */
class WebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }

    public function test_halaman_selamat_datang_terbuka_untuk_umum(): void
    {
        $this->get('/')->assertOk()->assertSee('Selamat Datang')->assertSee('Masuk ke Sistem');
    }

    public function test_halaman_selamat_datang_untuk_pengguna_login_menawarkan_dashboard(): void
    {
        $this->actingAs($this->user('admin'))->get('/')
            ->assertOk()->assertSee('Buka Dashboard');
    }

    public function test_halaman_login_tampil_dan_dashboard_butuh_login(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk');
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/pengguna')->assertRedirect(route('login'));
    }

    public function test_login_web_berhasil_menuju_dashboard(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'Admin#2026'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->user('admin'));
    }

    public function test_login_web_gagal_menampilkan_galat_per_field(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'salah'])
            ->assertSessionHasErrors('username');

        $this->post('/login', [])->assertSessionHasErrors(['username', 'password']);
    }

    public function test_dashboard_tampil_untuk_semua_peran(): void
    {
        foreach (['admin', 'dev1', 'operator.dinas'] as $username) {
            $this->actingAs($this->user($username))->get(route('dashboard'))
                ->assertOk()->assertSee('Dashboard');
        }
    }

    public function test_dashboard_admin_memuat_ringkasan_per_pd_dan_prioritas(): void
    {
        $this->actingAs($this->user('admin'))->get(route('dashboard'))
            ->assertSee('Permintaan per perangkat daerah')
            ->assertSee('Permintaan per prioritas');

        $this->actingAs($this->user('operator.dinas'))->get(route('dashboard'))
            ->assertDontSee('Permintaan per perangkat daerah');
    }

    public function test_data_tabel_operator_hanya_perangkat_daerahnya(): void
    {
        $op = $this->user('operator.dinas');
        $nama = PerangkatDaerah::find($op->perangkat_daerah_id)->nama;

        $res = $this->actingAs($op)->getJson(route('permintaan.data'))
            ->assertOk()
            ->assertJsonStructure(['data' => [['nomor', 'judul', 'status', 'prioritas', 'url']]]);

        $this->assertNotEmpty($res->json('data'));
        foreach ($res->json('data') as $baris) {
            $this->assertSame($nama, $baris['perangkat_daerah']);
        }
    }

    public function test_data_tabel_developer_hanya_tugasnya(): void
    {
        $dev = $this->user('dev1');

        $res = $this->actingAs($dev)->getJson(route('permintaan.data'))->assertOk();

        $this->assertCount(Permintaan::where('developer_id', $dev->id)->count(), $res->json('data'));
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

    public function test_data_tabel_butuh_login(): void
    {
        $this->getJson(route('permintaan.data'))->assertUnauthorized();
    }

    public function test_halaman_detail_tampil_untuk_semua_status_sesuai_peran(): void
    {
        $admin = $this->user('admin');
        foreach (Permintaan::all() as $p) {
            $this->actingAs($admin)->get(route('permintaan.show', $p))->assertOk()->assertSee($p->nomor);
        }

        $dev = $this->user('dev1');
        foreach (Permintaan::where('developer_id', $dev->id)->get() as $p) {
            $this->actingAs($dev)->get(route('permintaan.show', $p))->assertOk();
        }
    }

    public function test_panel_aksi_sesuai_status_dan_peran(): void
    {
        $diajukan = Permintaan::where('status', 'diajukan')->firstOrFail();
        $this->actingAs($this->user('admin'))->get(route('permintaan.show', $diajukan))
            ->assertSee('Alasan penolakan');

        $dikerjakan = Permintaan::where('status', 'dikerjakan')->firstOrFail();
        $dev = User::findOrFail($dikerjakan->developer_id);
        $this->actingAs($dev)->get(route('permintaan.show', $dikerjakan))
            ->assertSee('Catatan progres')
            ->assertSee('Selesaikan pekerjaan');

        // operator tidak pernah melihat panel aksi status
        $op = User::findOrFail($dikerjakan->pemohon_id);
        $this->actingAs($op)->get(route('permintaan.show', $dikerjakan))
            ->assertOk()->assertDontSee('Selesaikan pekerjaan');
    }

    public function test_operator_tidak_bisa_membuka_permintaan_perangkat_daerah_lain(): void
    {
        $op = $this->user('operator.dinas');
        $lain = Permintaan::where('perangkat_daerah_id', '!=', $op->perangkat_daerah_id)->firstOrFail();

        $this->actingAs($op)->get(route('permintaan.show', $lain))->assertForbidden();
        $this->actingAs($op)->get(route('permintaan.edit', $lain))->assertForbidden();
    }

    public function test_halaman_admin_ditolak_untuk_non_admin(): void
    {
        foreach (['operator.dinas', 'dev1'] as $username) {
            $u = $this->user($username);
            $this->actingAs($u)->get(route('admin.pengguna.index'))->assertForbidden();
            $this->actingAs($u)->get(route('admin.perangkat-daerah.index'))->assertForbidden();
            $this->actingAs($u)->post(route('admin.pengguna.store'), [])->assertForbidden();
        }
    }

    public function test_halaman_master_tampil_untuk_admin(): void
    {
        $admin = $this->user('admin');
        $this->actingAs($admin)->get(route('admin.pengguna.index'))->assertOk()->assertSee('operator.dinas');
        $this->actingAs($admin)->get(route('admin.pengguna.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pengguna.edit', $this->user('dev1')))->assertOk();
        $this->actingAs($admin)->get(route('admin.perangkat-daerah.index'))->assertOk()->assertSee('Diskominfo');
        $this->actingAs($admin)->get(route('admin.perangkat-daerah.create'))->assertOk();
    }

    public function test_admin_menambah_pengguna_dengan_password_ter_hash(): void
    {
        $pd = PerangkatDaerah::where('kode', 'DCA')->firstOrFail();

        $this->actingAs($this->user('admin'))->post(route('admin.pengguna.store'), [
            'nama' => 'Operator Baru',
            'username' => 'operator.baru',
            'email' => 'baru@contoh.test',
            'password' => 'Rahasia#2026',
            'peran' => 'operator',
            'perangkat_daerah_id' => $pd->id,
        ])->assertRedirect(route('admin.pengguna.index'));

        $baru = $this->user('operator.baru');
        $this->assertNotSame('Rahasia#2026', $baru->password);
        $this->assertTrue(Hash::check('Rahasia#2026', $baru->password));
    }

    public function test_validasi_pengguna_operator_wajib_perangkat_daerah_dan_username_unik(): void
    {
        $this->actingAs($this->user('admin'))->post(route('admin.pengguna.store'), [
            'nama' => 'X', 'username' => 'admin', 'password' => 'Rahasia#2026', 'peran' => 'operator',
        ])->assertSessionHasErrors(['username', 'perangkat_daerah_id']);
    }

    public function test_pengguna_yang_punya_jejak_tidak_bisa_dihapus(): void
    {
        $this->actingAs($this->user('admin'))
            ->delete(route('admin.pengguna.destroy', $this->user('operator.dinas')))
            ->assertSessionHasErrors('hapus');

        $this->assertDatabaseHas('users', ['username' => 'operator.dinas']);
    }

    public function test_admin_tidak_bisa_menghapus_akun_sendiri(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)->delete(route('admin.pengguna.destroy', $admin))
            ->assertSessionHasErrors('hapus');
    }

    public function test_perangkat_daerah_crud_dan_larangan_hapus_bila_terpakai(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)->post(route('admin.perangkat-daerah.store'), [
            'nama' => 'Badan Baru', 'kode' => 'BBR', 'jenis' => 'badan',
        ])->assertRedirect(route('admin.perangkat-daerah.index'));

        $baru = PerangkatDaerah::where('kode', 'BBR')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.perangkat-daerah.destroy', $baru))
            ->assertRedirect(route('admin.perangkat-daerah.index'));
        $this->assertDatabaseMissing('perangkat_daerah', ['kode' => 'BBR']);

        $terpakai = PerangkatDaerah::where('kode', 'KMF')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.perangkat-daerah.destroy', $terpakai))
            ->assertSessionHasErrors('hapus');
    }

    public function test_kode_perangkat_daerah_harus_unik(): void
    {
        $this->actingAs($this->user('admin'))->post(route('admin.perangkat-daerah.store'), [
            'nama' => 'Dobel', 'kode' => 'KMF', 'jenis' => 'dinas',
        ])->assertSessionHasErrors('kode');
    }
}
