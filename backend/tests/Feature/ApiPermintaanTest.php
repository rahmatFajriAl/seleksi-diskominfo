<?php

namespace Tests\Feature;

use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ApiPermintaanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function login(string $username, string $password): string
    {
        return $this->postJson('/api/login', ['username' => $username, 'password' => $password])
            ->assertOk()
            ->json('data.token');
    }

    /** Panggil API dengan token; guard di-reset agar tiap request benar-benar memakai token-nya. */
    private function api(string $token, string $method, string $uri, array $data = []): TestResponse
    {
        $this->app['auth']->forgetGuards();

        return $this->withToken($token)->json($method, $uri, $data);
    }

    public function test_login_berhasil_mengembalikan_token_dan_data_pengguna(): void
    {
        $this->postJson('/api/login', ['username' => 'admin', 'password' => 'Admin#2026'])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.peran', 'admin')
            ->assertJsonStructure(['success', 'message', 'data' => ['token', 'token_type', 'user' => ['id', 'nama', 'username', 'peran']]])
            ->assertJsonMissingPath('data.user.password');
    }

    public function test_login_bisa_dengan_email(): void
    {
        $this->postJson('/api/login', ['email' => 'admin@contoh.test', 'password' => 'Admin#2026'])
            ->assertOk();
    }

    public function test_login_password_salah_401(): void
    {
        $this->postJson('/api/login', ['username' => 'admin', 'password' => 'salah'])
            ->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_login_tanpa_input_422_dengan_rincian_per_field(): void
    {
        $this->postJson('/api/login', [])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['password']]);
    }

    public function test_tanpa_token_401(): void
    {
        $this->getJson('/api/me')->assertStatus(401)->assertJsonPath('success', false);
        $this->getJson('/api/permintaan')->assertStatus(401);
    }

    public function test_token_palsu_401(): void
    {
        $this->api('token-ngawur', 'GET', '/api/me')->assertStatus(401)->assertJsonPath('success', false);
    }

    public function test_me_mengembalikan_pengguna_yang_login(): void
    {
        $token = $this->login('dev1', 'Dev#2026');

        $this->api($token, 'GET', '/api/me')
            ->assertOk()
            ->assertJsonPath('data.username', 'dev1')
            ->assertJsonPath('data.peran', 'developer');
    }

    public function test_daftar_operator_hanya_perangkat_daerahnya_dan_formatnya_sesuai_soal(): void
    {
        $token = $this->login('operator.dinas', 'Operator#2026');
        $op = User::where('username', 'operator.dinas')->firstOrFail()->load('perangkatDaerah');

        $res = $this->api($token, 'GET', '/api/permintaan?per_page=100')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'success', 'message',
                'data' => [['id', 'nomor', 'judul', 'jenis', 'status', 'prioritas', 'perangkat_daerah', 'target_tanggal', 'updated_at']],
                'meta' => ['page', 'per_page', 'total'],
            ]);

        foreach ($res->json('data') as $item) {
            $this->assertSame($op->perangkatDaerah->nama, $item['perangkat_daerah']);
        }

        $this->assertSame(
            Permintaan::where('perangkat_daerah_id', $op->perangkat_daerah_id)->count(),
            $res->json('meta.total')
        );
    }

    public function test_filter_status_dan_paginasi(): void
    {
        $token = $this->login('admin', 'Admin#2026');

        $res = $this->api($token, 'GET', '/api/permintaan?status=selesai')->assertOk();
        $this->assertSame(Permintaan::where('status', 'selesai')->count(), $res->json('meta.total'));
        foreach ($res->json('data') as $item) {
            $this->assertSame('selesai', $item['status']);
        }

        $res = $this->api($token, 'GET', '/api/permintaan?per_page=4&page=2')->assertOk();
        $this->assertCount(4, $res->json('data'));
        $this->assertSame(2, $res->json('meta.page'));
        $this->assertSame(4, $res->json('meta.per_page'));
        $this->assertSame(15, $res->json('meta.total'));
    }

    public function test_status_tidak_valid_422(): void
    {
        $token = $this->login('admin', 'Admin#2026');

        $this->api($token, 'GET', '/api/permintaan?status=ngawur')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['status']]);
    }

    public function test_developer_hanya_melihat_tugasnya(): void
    {
        $token = $this->login('dev1', 'Dev#2026');
        $dev = User::where('username', 'dev1')->firstOrFail();

        $res = $this->api($token, 'GET', '/api/permintaan?per_page=100')->assertOk();

        $this->assertEqualsCanonicalizing(
            Permintaan::where('developer_id', $dev->id)->pluck('id')->all(),
            collect($res->json('data'))->pluck('id')->all()
        );
    }

    public function test_detail_milik_sendiri_200_beserta_riwayat(): void
    {
        $token = $this->login('operator.dinas', 'Operator#2026');
        $op = User::where('username', 'operator.dinas')->firstOrFail();
        $milik = Permintaan::where('perangkat_daerah_id', $op->perangkat_daerah_id)->firstOrFail();

        $this->api($token, 'GET', "/api/permintaan/{$milik->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $milik->id)
            ->assertJsonStructure(['data' => ['deskripsi', 'pemohon', 'lampiran', 'riwayat' => [['status_dari', 'status_ke', 'oleh', 'catatan', 'waktu']]]]);
    }

    public function test_detail_perangkat_daerah_lain_403(): void
    {
        $token = $this->login('operator.dinas', 'Operator#2026');
        $op = User::where('username', 'operator.dinas')->firstOrFail();
        $lain = Permintaan::where('perangkat_daerah_id', '!=', $op->perangkat_daerah_id)->firstOrFail();

        $this->api($token, 'GET', "/api/permintaan/{$lain->id}")
            ->assertStatus(403)
            ->assertJsonPath('success', false);
    }

    public function test_detail_tidak_ada_404(): void
    {
        $token = $this->login('admin', 'Admin#2026');

        $this->api($token, 'GET', '/api/permintaan/99999')
            ->assertStatus(404)
            ->assertJsonPath('success', false);
    }

    public function test_alamat_api_yang_tidak_ada_tetap_json_404(): void
    {
        $this->getJson('/api/tidak-ada')->assertStatus(404)->assertJsonPath('success', false);
    }

    public function test_ubah_status_lewat_api_loncat_ditolak_422(): void
    {
        $token = $this->login('admin', 'Admin#2026');
        $p = Permintaan::where('status', 'diajukan')->firstOrFail();

        $this->api($token, 'PATCH', "/api/permintaan/{$p->id}/status", ['status' => 'selesai'])
            ->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    public function test_operator_membuat_permintaan_lewat_api(): void
    {
        $token = $this->login('operator.kecamatan', 'Operator#2026');

        $this->api($token, 'POST', '/api/permintaan', [
            'judul' => 'Dari mobile',
            'jenis' => 'aplikasi_baru',
            'deskripsi' => str_repeat('a', 25),
            'target_tanggal' => now()->addMonth()->toDateString(),
        ])->assertStatus(201)
            ->assertJsonPath('data.status', 'diajukan')
            ->assertJsonPath('data.perangkat_daerah', 'Kecamatan Contoh B');
    }

    public function test_logout_mencabut_token(): void
    {
        $token = $this->login('operator.kecamatan', 'Operator#2026');

        $this->api($token, 'POST', '/api/logout')->assertOk()->assertJsonPath('success', true);
        $this->api($token, 'GET', '/api/me')->assertStatus(401);
    }
}
