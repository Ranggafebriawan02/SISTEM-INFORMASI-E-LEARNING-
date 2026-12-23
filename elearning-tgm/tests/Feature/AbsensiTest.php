<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Pengajaran;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AbsensiTest extends TestCase
{
    use RefreshDatabase;

    private Pengajaran $pengajaran;
    private Guru $guru;
    private Siswa $siswa1;
    private Siswa $siswa2;

    protected function setUp(): void
    {
        parent::setUp();

        $ta = TahunAjaran::create(['tahun' => '2026/2027', 'semester' => 'Ganjil', 'is_active' => true]);
        $this->guru = $this->buatGuru('T01');
        $kelas = Kelas::create(['nama_kelas' => 'XII.1', 'tingkat' => 'XII']);
        $mapel = Mapel::create(['nama_mapel' => 'Matematika', 'kkm' => 75, 'aktif_elearning' => true]);
        $this->pengajaran = Pengajaran::create([
            'guru_id' => $this->guru->id,
            'mapel_id' => $mapel->id,
            'kelas_id' => $kelas->id,
            'tahun_ajaran_id' => $ta->id,
            'kkm' => 75,
        ]);
        $this->siswa1 = $this->buatSiswa($kelas, '1001', 'Budi');
        $this->siswa2 = $this->buatSiswa($kelas, '1002', 'Citra');

        $this->actingAs($this->guru->user);
    }

    private function buatUser(string $username, string $role): User
    {
        return User::create([
            'username' => $username,
            'name' => ucfirst($username),
            'email' => $username . '@test.sch.id',
            'password' => Hash::make('123456'),
            'role' => $role,
        ]);
    }

    private function buatGuru(string $kode): Guru
    {
        return Guru::create([
            'user_id' => $this->buatUser(strtolower($kode), 'guru')->id,
            'kode_guru' => $kode,
            'nama' => 'Guru ' . $kode,
        ]);
    }

    private function buatSiswa(Kelas $kelas, string $nis, string $nama): Siswa
    {
        return Siswa::create([
            'user_id' => $this->buatUser('s' . $nis, 'siswa')->id,
            'kelas_id' => $kelas->id,
            'nis' => $nis,
            'nama' => $nama,
            'jenis_kelamin' => 'L',
        ]);
    }

    private function simpanAbsensi(string $tanggal, int $pertemuan, array $status, array $keterangan = []): void
    {
        $this->post(route('guru.absensi.store'), [
            'pengajaran_id' => $pengajaranId = $this->pengajaran->id,
            'tanggal' => $tanggal,
            'pertemuan' => $pertemuan,
            'status' => $status,
            'keterangan' => $keterangan,
        ])->assertRedirect(route('guru.dashboard', [
            'tab' => 'absensi',
            'kelas_id' => $this->pengajaran->kelas_id,
            'pengajaran_id' => $pengajaranId,
            'tanggal' => $tanggal,
            'pertemuan' => $pertemuan,
        ]))->assertSessionHas('success');
    }

    private function bukaAbsensi(string $tanggal, int $pertemuan): \Illuminate\Testing\TestResponse
    {
        return $this->get(route('guru.dashboard', [
            'tab' => 'absensi',
            'kelas_id' => $this->pengajaran->kelas_id,
            'pengajaran_id' => $this->pengajaran->id,
            'tanggal' => $tanggal,
            'pertemuan' => $pertemuan,
        ]))->assertOk();
    }

    public function test_guru_bisa_simpan_dan_melihat_lagi_absensi(): void
    {
        $this->simpanAbsensi('2026-01-05', 2, [
            $this->siswa1->id => 'S',
            $this->siswa2->id => 'H',
        ], [$this->siswa1->id => 'Demam']);

        $tersimpan = Absensi::where('pengajaran_id', $this->pengajaran->id)
            ->where('siswa_id', $this->siswa1->id)
            ->where('pertemuan', 2)
            ->whereDate('tanggal', '2026-01-05')
            ->first();
        $this->assertNotNull($tersimpan);
        $this->assertSame('S', $tersimpan->status);
        $this->assertSame('Demam', $tersimpan->keterangan);

        $html = $this->bukaAbsensi('2026-01-05', 2)->getContent();
        $this->assertMatchesRegularExpression('/name="status\[' . $this->siswa1->id . '\]" value="S"\s+class="sr-only peer"\s+checked/s', $html);
        $this->assertStringContainsString('Demam', $html);
    }

    public function test_pertemuan_berbeda_tanggal_sama_tidak_saling_menimpa(): void
    {
        $this->simpanAbsensi('2026-01-05', 1, [$this->siswa1->id => 'S']);
        $this->simpanAbsensi('2026-01-05', 2, [$this->siswa1->id => 'A']);

        $this->assertSame(2, Absensi::where('siswa_id', $this->siswa1->id)->count());
        $this->assertDatabaseHas('absensis', ['siswa_id' => $this->siswa1->id, 'pertemuan' => 1, 'status' => 'S']);
        $this->assertDatabaseHas('absensis', ['siswa_id' => $this->siswa1->id, 'pertemuan' => 2, 'status' => 'A']);

        // Membuka pertemuan 1 tidak boleh menampilkan status pertemuan 2.
        $html = $this->bukaAbsensi('2026-01-05', 1)->getContent();
        $this->assertMatchesRegularExpression('/name="status\[' . $this->siswa1->id . '\]" value="S"\s+class="sr-only peer"\s+checked/s', $html);
        $this->assertDoesNotMatchRegularExpression('/name="status\[' . $this->siswa1->id . '\]" value="A"\s+class="sr-only peer"\s+checked/s', $html);
    }

    public function test_simpan_ulang_pertemuan_dan_tanggal_sama_memperbarui(): void
    {
        $this->simpanAbsensi('2026-01-05', 1, [$this->siswa1->id => 'S']);
        $this->simpanAbsensi('2026-01-05', 1, [$this->siswa1->id => 'I'], [$this->siswa1->id => 'Keperluan keluarga']);

        $this->assertSame(1, Absensi::where('siswa_id', $this->siswa1->id)->count());
        $this->assertDatabaseHas('absensis', [
            'siswa_id' => $this->siswa1->id,
            'pertemuan' => 1,
            'status' => 'I',
            'keterangan' => 'Keperluan keluarga',
        ]);
    }

    public function test_tanggal_bisa_disesuaikan(): void
    {
        $this->simpanAbsensi('2026-01-05', 1, [$this->siswa1->id => 'S']);
        $this->simpanAbsensi('2026-01-12', 1, [$this->siswa1->id => 'H']);

        $this->assertSame('S', Absensi::where('siswa_id', $this->siswa1->id)->whereDate('tanggal', '2026-01-05')->first()?->status);
        $this->assertSame('H', Absensi::where('siswa_id', $this->siswa1->id)->whereDate('tanggal', '2026-01-12')->first()?->status);

        $html = $this->bukaAbsensi('2026-01-12', 1)->getContent();
        $this->assertMatchesRegularExpression('/name="status\[' . $this->siswa1->id . '\]" value="H"\s+class="sr-only peer"\s+checked/s', $html);
        $this->assertDoesNotMatchRegularExpression('/name="status\[' . $this->siswa1->id . '\]" value="S"\s+class="sr-only peer"\s+checked/s', $html);
    }

    public function test_rekap_kehadiran_menampilkan_jumlah_h_s_i_a(): void
    {
        $this->simpanAbsensi('2026-01-05', 1, [
            $this->siswa1->id => 'S',
            $this->siswa2->id => 'H',
        ]);
        $this->simpanAbsensi('2026-01-12', 2, [
            $this->siswa1->id => 'H',
            $this->siswa2->id => 'A',
        ]);
        $this->simpanAbsensi('2026-01-19', 3, [
            $this->siswa1->id => 'I',
            $this->siswa2->id => 'H',
        ]);

        $this->bukaAbsensi('2026-01-05', 1)
            ->assertSee('Rekap Kehadiran')
            ->assertSeeInOrder(['Budi', '1', '1', '1', '0', '3'])
            ->assertSeeInOrder(['Citra', '2', '0', '0', '1', '3']);
    }

    public function test_pertemuan_default_adalah_pertemuan_berikutnya(): void
    {
        $this->simpanAbsensi('2026-01-05', 1, [$this->siswa1->id => 'H']);
        $this->simpanAbsensi('2026-01-12', 2, [$this->siswa1->id => 'H']);

        // Tanpa parameter pertemuan, form menawarkan pertemuan berikutnya (3).
        $this->get(route('guru.dashboard', [
            'tab' => 'absensi',
            'pengajaran_id' => $this->pengajaran->id,
        ]))->assertOk()
            ->assertSee('name="pertemuan" min="1" max="100" value="3"', false);
    }

    public function test_guru_lain_dan_siswa_tidak_bisa_mengisi_absensi(): void
    {
        $guruLain = $this->buatGuru('T02');
        $this->actingAs($guruLain->user);
        $this->post(route('guru.absensi.store'), [
            'pengajaran_id' => $this->pengajaran->id,
            'tanggal' => '2026-01-05',
            'pertemuan' => 1,
            'status' => [$this->siswa1->id => 'A'],
        ])->assertNotFound();
        $this->assertDatabaseMissing('absensis', ['siswa_id' => $this->siswa1->id]);

        $this->actingAs($this->siswa1->user);
        $this->post(route('guru.absensi.store'), [
            'pengajaran_id' => $this->pengajaran->id,
            'tanggal' => '2026-01-05',
            'pertemuan' => 1,
            'status' => [$this->siswa1->id => 'A'],
        ])->assertForbidden();
    }
}
