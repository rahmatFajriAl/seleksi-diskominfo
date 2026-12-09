<?php

namespace Tests\Feature;

use App\Exceptions\WorkflowException;
use App\Models\Permintaan;
use App\Models\User;
use App\Services\PermintaanWorkflow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlurPermintaanTest extends TestCase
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

    public function test_alur_lengkap_dari_diajukan_sampai_selesai(): void
    {
        $w = app(PermintaanWorkflow::class);
        $op = $this->user('operator.dinas');
        $admin = $this->user('admin');
        $dev = $this->user('dev1');

        $p = $w->ajukan($op, [
            'judul' => 'Uji alur',
            'jenis' => 'aplikasi_baru',
            'deskripsi' => str_repeat('x', 30),
            'target_tanggal' => now()->addMonth()->toDateString(),
        ]);
        $this->assertSame('diajukan', $p->status);

        $w->ubahStatus($p, $admin, 'diverifikasi');
        $w->ubahStatus($p, $admin, 'disetujui', ['prioritas' => 'tinggi', 'developer_id' => $dev->id]);
        $w->ubahStatus($p, $dev, 'dikerjakan');
        $w->tambahCatatan($p, $dev, 'Progres 50%');
        $w->ubahStatus($p, $dev, 'selesai', ['catatan' => 'Sudah diserahkan.']);

        $p->refresh();
        $this->assertSame('selesai', $p->status);
        $this->assertCount(6, $p->riwayat); // diajukan, diverifikasi, disetujui, dikerjakan, catatan, selesai
    }

    public function test_loncat_status_ditolak_server(): void
    {
        $p = Permintaan::where('status', 'diajukan')->firstOrFail();

        $this->expectException(WorkflowException::class);
        $this->expectExceptionCode(422);
        app(PermintaanWorkflow::class)->ubahStatus($p, $this->user('admin'), 'selesai');
    }

    public function test_penolakan_wajib_alasan(): void
    {
        $p = Permintaan::where('status', 'diajukan')->firstOrFail();

        $this->actingAs($this->user('admin'))
            ->patchJson(route('permintaan.status', $p), ['status' => 'ditolak'])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('errors.catatan.0', 'Alasan penolakan wajib diisi.');
    }

    public function test_persetujuan_wajib_prioritas_dan_developer(): void
    {
        $p = Permintaan::where('status', 'diverifikasi')->firstOrFail();

        $this->actingAs($this->user('admin'))
            ->patchJson(route('permintaan.status', $p), ['status' => 'disetujui'])
            ->assertStatus(422);
    }

    public function test_operator_tidak_bisa_melihat_permintaan_pd_lain(): void
    {
        $op = $this->user('operator.dinas');
        $lain = Permintaan::where('perangkat_daerah_id', '!=', $op->perangkat_daerah_id)->firstOrFail();

        $this->actingAs($op)->get(route('permintaan.show', $lain))->assertForbidden();
    }

    public function test_developer_tidak_bisa_menyentuh_tugas_developer_lain(): void
    {
        $dev = $this->user('dev1');
        $lain = Permintaan::whereNotNull('developer_id')->where('developer_id', '!=', $dev->id)->firstOrFail();

        $this->actingAs($dev)->get(route('permintaan.show', $lain))->assertForbidden();
        $this->actingAs($dev)->patchJson(route('permintaan.status', $lain), ['status' => 'dikerjakan'])->assertForbidden();
    }

    public function test_operator_tidak_boleh_mengubah_status(): void
    {
        $op = $this->user('operator.dinas');
        $milik = Permintaan::where('pemohon_id', $op->id)->where('status', 'diajukan')->firstOrFail();

        $this->actingAs($op)
            ->patchJson(route('permintaan.status', $milik), ['status' => 'diverifikasi'])
            ->assertForbidden();
    }

    public function test_operator_tidak_bisa_mengubah_permintaan_yang_sudah_diproses(): void
    {
        $op = $this->user('operator.dinas');
        $sudah = Permintaan::where('pemohon_id', $op->id)->where('status', '!=', 'diajukan')->firstOrFail();

        $this->actingAs($op)->put(route('permintaan.update', $sudah), [
            'judul' => 'Ubah paksa',
            'jenis' => 'perbaikan_bug',
            'deskripsi' => str_repeat('y', 30),
            'target_tanggal' => now()->addMonth()->toDateString(),
        ])->assertForbidden();

        $this->actingAs($op)->delete(route('permintaan.destroy', $sudah))->assertForbidden();
    }

    public function test_halaman_terbatas_butuh_login(): void
    {
        $this->get(route('permintaan.index'))->assertRedirect(route('login'));
    }
}
