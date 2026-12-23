<?php

namespace Tests\Feature;

use App\Models\BankSoal;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Kuis;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Pengajaran;
use App\Models\Remedial;
use App\Models\Siswa;
use App\Models\SoalKuis;
use App\Models\TahunAjaran;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class ElearningTest extends TestCase
{
    use RefreshDatabase;

    private TahunAjaran $tahunAjaran;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->tahunAjaran = TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);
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

    private function buatAdmin(): User
    {
        return $this->buatUser('admin', 'admin');
    }

    private function buatGuru(string $kode = 'T01'): Guru
    {
        $user = $this->buatUser(strtolower($kode), 'guru');

        return Guru::create([
            'user_id' => $user->id,
            'kode_guru' => $kode,
            'nama' => 'Guru ' . $kode,
        ]);
    }

    private function buatKelas(string $nama = 'XII.1', string $tingkat = 'XII'): Kelas
    {
        return Kelas::create(['nama_kelas' => $nama, 'tingkat' => $tingkat]);
    }

    private function buatMapel(string $nama, bool $aktif): Mapel
    {
        return Mapel::create(['nama_mapel' => $nama, 'kkm' => 75, 'aktif_elearning' => $aktif]);
    }

    private function buatSiswa(Kelas $kelas, string $nis, string $nama): Siswa
    {
        $user = $this->buatUser('siswa' . $nis, 'siswa');

        return Siswa::create([
            'user_id' => $user->id,
            'kelas_id' => $kelas->id,
            'nis' => $nis,
            'nama' => $nama,
            'jenis_kelamin' => 'L',
        ]);
    }

    private function buatPengajaran(Guru $guru, Mapel $mapel, Kelas $kelas, int $kkm = 75): Pengajaran
    {
        return Pengajaran::create([
            'guru_id' => $guru->id,
            'mapel_id' => $mapel->id,
            'kelas_id' => $kelas->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'kkm' => $kkm,
        ]);
    }

    public function test_login_berhasil_untuk_ketiga_role_dan_gagal_untuk_password_salah(): void
    {
        $this->buatAdmin();
        $guru = $this->buatGuru('T01');
        $this->buatUser('admin2', 'admin'); // pastikan tidak bentrok

        $this->post('/login', ['username' => 'admin', 'password' => '123456'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout')->assertRedirect(route('login'));

        $this->post('/login', ['username' => strtolower($guru->kode_guru), 'password' => '123456'])
            ->assertRedirect(route('guru.dashboard'));
        $this->post('/logout');

        $this->from('/')->post('/login', ['username' => 'admin', 'password' => 'salah'])
            ->assertRedirect('/')
            ->assertSessionHasErrors('username');
        $this->assertGuest();

        // Tombol login cepat demo mengisi otomatis ketiga akun yang dipakai.
        $this->get('/')->assertOk()
            ->assertSee('data-username="admin"', false)
            ->assertSee('data-username="ahmad.fadhli.azka"', false)
            ->assertSee('data-password="guru123"', false)
            ->assertSee('data-password="123456"', false);
    }

    public function test_siswa_tidak_bisa_menjalankan_aksi_guru_atau_admin(): void
    {
        $kelas = $this->buatKelas();
        $siswa = $this->buatSiswa($kelas, '1001', 'Budi');

        $this->actingAs($siswa->user);

        $this->post('/guru/materi', ['pengajaran_id' => 1, 'pertemuan' => 1, 'judul' => 'Hack'])
            ->assertForbidden();
        $this->post('/admin/guru', ['kode_guru' => 'ZZ', 'nama' => 'Hack'])
            ->assertForbidden();
        $this->assertDatabaseMissing('guru', ['kode_guru' => 'ZZ']);
    }

    public function test_admin_tidak_bisa_membuat_pengajaran_untuk_mapel_nonaktif(): void
    {
        $this->actingAs($this->buatAdmin());

        $guru = $this->buatGuru();
        $kelas = $this->buatKelas();
        $matematika = $this->buatMapel('Matematika', true);
        $fisika = $this->buatMapel('Fisika', false);

        $this->post(route('admin.pengajaran.store'), [
            'guru_id' => $guru->id,
            'mapel_id' => $fisika->id,
            'kelas_id' => $kelas->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'kkm' => 75,
        ])->assertSessionHasErrors('mapel_id');
        $this->assertDatabaseMissing('pengajaran', ['mapel_id' => $fisika->id]);

        $this->post(route('admin.pengajaran.store'), [
            'guru_id' => $guru->id,
            'mapel_id' => $matematika->id,
            'kelas_id' => $kelas->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'kkm' => 75,
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('pengajaran', ['mapel_id' => $matematika->id, 'guru_id' => $guru->id]);
    }

    public function test_guru_tidak_bisa_membuat_bank_soal_untuk_mapel_nonaktif(): void
    {
        $guru = $this->buatGuru();
        $kelas = $this->buatKelas();
        $fisika = $this->buatMapel('Fisika', false);
        $matematika = $this->buatMapel('Matematika', true);
        // Pengajaran nonaktif dibuat langsung di DB (simulasi data lama).
        $this->buatPengajaran($guru, $fisika, $kelas);
        $this->buatPengajaran($guru, $matematika, $kelas);

        $this->actingAs($guru->user);

        $payload = [
            'jenis' => 'pilihan_ganda',
            'pertanyaan' => 'Ibu kota?',
            'opsi_a' => 'A',
            'opsi_b' => 'B',
            'opsi_c' => 'C',
            'opsi_d' => 'D',
            'kunci_jawaban' => 'A',
        ];

        $this->post(route('guru.bankSoal.store'), $payload + ['mapel_id' => $fisika->id])
            ->assertForbidden();
        $this->assertDatabaseMissing('bank_soal', ['mapel_id' => $fisika->id]);

        $this->post(route('guru.bankSoal.store'), $payload + ['mapel_id' => $matematika->id])
            ->assertSessionHas('success');
        $this->assertDatabaseHas('bank_soal', ['mapel_id' => $matematika->id]);
    }

    public function test_kuis_dan_tugas_online_masuk_satu_rekap_terpadu(): void
    {
        $guru = $this->buatGuru();
        $kelas = $this->buatKelas();
        $matematika = $this->buatMapel('Matematika', true);
        $pengajaran = $this->buatPengajaran($guru, $matematika, $kelas);
        $budi = $this->buatSiswa($kelas, '1001', 'Budi');
        $citra = $this->buatSiswa($kelas, '1002', 'Citra');

        $bankSoal = BankSoal::create([
            'guru_id' => $guru->id,
            'mapel_id' => $matematika->id,
            'jenis' => 'pilihan_ganda',
            'pertanyaan' => '2 + 2 = ?',
            'opsi_a' => '4',
            'opsi_b' => '3',
            'opsi_c' => '5',
            'opsi_d' => '6',
            'kunci_jawaban' => 'A',
        ]);
        $kuis = Kuis::create([
            'pengajaran_id' => $pengajaran->id,
            'judul' => 'Kuis 1',
            'durasi_menit' => 60,
            'jadwal_mulai' => now()->subMinutes(10),
            'jadwal_selesai' => now()->addHour(),
        ]);
        $soal = SoalKuis::create(['kuis_id' => $kuis->id, 'bank_soal_id' => $bankSoal->id, 'bobot' => 10]);

        // Siswa membuka kuis (waktu mulai tercatat di server) lalu mengerjakan
        // -> skor masuk komponen Ulangan Harian; nilai akhir masih 0 (komponen belum lengkap).
        $this->actingAs($budi->user);
        $this->get(route('siswa.kuis.show', $kuis))->assertOk();
        $this->post(route('siswa.kuis.submit', $kuis), ['jawaban' => [$soal->id => 'A']])
            ->assertRedirect(route('siswa.kuis.show', $kuis));
        $this->assertDatabaseHas('hasil_kuis', ['kuis_id' => $kuis->id, 'siswa_id' => $budi->id, 'skor' => 100]);
        $this->assertDatabaseHas('nilai', ['pengajaran_id' => $pengajaran->id, 'siswa_id' => $budi->id, 'nilai_akhir' => 0]);

        // Siswa mengumpulkan tugas -> berkas hierarkis per kelas/mapel/NIS.
        $tugas = Tugas::create([
            'pengajaran_id' => $pengajaran->id,
            'judul' => 'Tugas 1',
            'deskripsi' => 'Kerjakan',
            'batas_waktu' => now()->addDay(),
        ]);
        $this->post(route('siswa.tugas.kumpul', $tugas), [
            'file_jawaban' => UploadedFile::fake()->create('jawaban.pdf', 10, 'application/pdf'),
        ])->assertSessionHas('success');

        $pengumpulan = \App\Models\PengumpulanTugas::where('tugas_id', $tugas->id)->where('siswa_id', $budi->id)->firstOrFail();
        $this->assertStringStartsWith('pengumpulan_tugas/XII.1/Matematika/1001/', $pengumpulan->file_path);
        Storage::disk('public')->assertExists($pengumpulan->file_path);

        // Guru menilai tugas 80 -> masuk komponen Nilai Tugas; nilai akhir masih 0 (UTS/UAS belum terisi).
        $this->actingAs($guru->user);
        $this->post(route('guru.pengumpulan.nilai', $pengumpulan), ['nilai' => 80, 'komentar' => 'Bagus'])
            ->assertSessionHas('success');
        $this->assertDatabaseHas('nilai', ['pengajaran_id' => $pengajaran->id, 'siswa_id' => $budi->id, 'nilai_akhir' => 0]);

        // Guru mengisi UTS 90 & UAS 80 -> komponen lengkap, nilai akhir = (80 + 100 + 90 + 80) / 4 = 87.5.
        $this->post(route('guru.nilai.store'), [
            'pengajaran_id' => $pengajaran->id,
            'siswa_id' => $budi->id,
            'nilai_uts' => 90,
            'nilai_uas' => 80,
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('nilai', ['pengajaran_id' => $pengajaran->id, 'siswa_id' => $budi->id, 'nilai_akhir' => 87.5]);

        // Satu tampilan rekap guru menampilkan kedua sumber nilai.
        $this->get(route('guru.dashboard', ['tab' => 'rekap', 'pengajaran_id' => $pengajaran->id]))
            ->assertOk()
            ->assertSee('Nilai<br>Tugas', false)
            ->assertSee('Ulangan<br>Harian', false)
            ->assertSee('87.5');

        // Tab tugas menandai siswa yang belum mengumpulkan.
        $this->get(route('guru.dashboard', ['tab' => 'tugas', 'pengajaran_id' => $pengajaran->id]))
            ->assertOk()
            ->assertSee('Belum mengumpulkan')
            ->assertSee('Citra');

        // Siswa melihat komponen yang sama di rekap nilainya.
        $this->actingAs($budi->user);
        $this->get(route('siswa.dashboard', ['tab' => 'nilai']))
            ->assertOk()
            ->assertSee('Nilai Tugas')
            ->assertSee('Ulangan Harian')
            ->assertSee('87.5');
    }

    public function test_komponen_kosong_tidak_dianggap_nol_dan_remedial_memperbarui_rekap(): void
    {
        $guru = $this->buatGuru();
        $kelas = $this->buatKelas();
        $matematika = $this->buatMapel('Matematika', true);
        $pengajaran = $this->buatPengajaran($guru, $matematika, $kelas);
        $dedi = $this->buatSiswa($kelas, '1003', 'Dedi');

        $this->actingAs($guru->user);

        // Hanya UTS yang diisi -> komponen belum lengkap, nilai akhir masih 0 (bukan langsung 60).
        $this->post(route('guru.nilai.store'), [
            'pengajaran_id' => $pengajaran->id,
            'siswa_id' => $dedi->id,
            'nilai_uts' => 60,
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('nilai', ['siswa_id' => $dedi->id, 'nilai_akhir' => 0]);

        // Lengkapi komponen lain: tugas online 60, ulangan harian (kuis) 60, luring 60, UAS 60 -> nilai akhir 60.
        $tugasDedi = Tugas::create([
            'pengajaran_id' => $pengajaran->id,
            'judul' => 'Tugas Dedi',
            'deskripsi' => 'Kerjakan',
            'batas_waktu' => now()->addDay(),
        ]);
        \App\Models\PengumpulanTugas::create([
            'tugas_id' => $tugasDedi->id,
            'siswa_id' => $dedi->id,
            'file_path' => 'tes.pdf',
            'status' => 'tepat_waktu',
            'nilai' => 60,
            'dikumpulkan_pada' => now(),
        ]);
        $kuisDedi = Kuis::create([
            'pengajaran_id' => $pengajaran->id,
            'judul' => 'Ulangan Harian Dedi',
            'durasi_menit' => 60,
            'jadwal_mulai' => now()->subHour(),
            'jadwal_selesai' => now()->addHour(),
        ]);
        \App\Models\HasilKuis::create([
            'kuis_id' => $kuisDedi->id,
            'siswa_id' => $dedi->id,
            'jawaban_json' => [],
            'skor' => 60,
            'selesai_pada' => now(),
        ]);
        $this->post(route('guru.nilai.store'), [
            'pengajaran_id' => $pengajaran->id,
            'siswa_id' => $dedi->id,
            'nilai_tugas_luring' => 60,
            'nilai_uts' => 60,
            'nilai_uas' => 60,
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('nilai', ['siswa_id' => $dedi->id, 'nilai_akhir' => 60]);

        $nilai = Nilai::where('siswa_id', $dedi->id)->firstOrFail();

        // Guru menugaskan remedial, siswa mengumpulkan secara daring.
        $this->post(route('guru.remedial.store'), ['nilai_id' => $nilai->id, 'tugas_remedial' => 'Ulangi bab 1'])
            ->assertSessionHas('success');
        $remedial = Remedial::where('nilai_id', $nilai->id)->firstOrFail();

        $this->actingAs($dedi->user);
        $this->post(route('siswa.remedial.kumpul', $remedial), [
            'file_jawaban' => UploadedFile::fake()->create('remedial.pdf', 10, 'application/pdf'),
        ])->assertSessionHas('success');
        $remedial->refresh();
        $this->assertStringStartsWith('remedial/XII.1/Matematika/1003/', (string) $remedial->file_jawaban);

        // Guru menginput nilai remedial -> remedial selesai & nilai akhir menjadi 85.
        $this->actingAs($guru->user);
        $this->post(route('guru.remedial.nilai', $remedial), ['nilai_remedial' => 85])
            ->assertSessionHas('success');
        $this->assertDatabaseHas('remedial', ['id' => $remedial->id, 'status' => 'selesai', 'nilai_remedial' => 85]);
        $this->assertDatabaseHas('nilai', ['id' => $nilai->id, 'nilai_akhir' => 85]);
    }

    public function test_ekspor_rekap_berupa_xlsx_asli(): void
    {
        $guru = $this->buatGuru();
        $kelas = $this->buatKelas();
        $matematika = $this->buatMapel('Matematika', true);
        $pengajaran = $this->buatPengajaran($guru, $matematika, $kelas);
        $budi = $this->buatSiswa($kelas, '1001', 'Budi');
        Nilai::create([
            'pengajaran_id' => $pengajaran->id,
            'siswa_id' => $budi->id,
            'nilai_uts' => 80,
            'nilai_akhir' => 80,
        ]);

        $this->actingAs($guru->user);
        $response = $this->get(route('guru.rekap.export', ['pengajaran_id' => $pengajaran->id]));

        $response->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $response->headers->get('Content-Type')
        );
        $this->assertStringContainsString('.xlsx', (string) $response->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('PK', $response->getContent());

        $tmp = tempnam(sys_get_temp_dir(), 'rekap_test_') . '.xlsx';
        file_put_contents($tmp, $response->getContent());
        $zip = new ZipArchive();
        $this->assertTrue($zip->open($tmp) === true);
        $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        @unlink($tmp);
        $this->assertStringContainsString('Budi', (string) $sheet);
        $this->assertStringContainsString('Ulangan Harian', (string) $sheet);
    }

    public function test_mapel_pengajaran_mengikuti_daftar_guru_terpilih(): void
    {
        $this->actingAs($this->buatAdmin());

        $guru = $this->buatGuru();
        $kelas = $this->buatKelas();
        $matematika = $this->buatMapel('Matematika', true);
        $kimia = $this->buatMapel('Kimia', true);
        // Guru ini sudah mengampu Matematika pada daftar pengajaran.
        $this->buatPengajaran($guru, $matematika, $kelas);

        // Halaman memuat kotak teks mapel (bukan dropdown) + peta guru -> mapelnya.
        $this->get(route('admin.dashboard', ['tab' => 'pengajaran']))
            ->assertOk()
            ->assertSee('id="pengajaran-guru"', false)
            ->assertSee('id="pengajaran-mapel"', false)
            ->assertSee('id="pengajaran-mapel-id"', false)
            ->assertDontSee('<select name="mapel_id"', false)
            ->assertSee('"nama":"Matematika"', false);

        // Server menolak mapel di luar daftar guru (Kimia).
        $this->post(route('admin.pengajaran.store'), [
            'guru_id' => $guru->id,
            'mapel_id' => $kimia->id,
            'kelas_id' => $kelas->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'kkm' => 75,
        ])->assertSessionHasErrors('mapel_id');
        $this->assertDatabaseMissing('pengajaran', ['guru_id' => $guru->id, 'mapel_id' => $kimia->id]);

        // Mapel sesuai daftar guru (Matematika) tetap dapat disimpan.
        $this->post(route('admin.pengajaran.store'), [
            'guru_id' => $guru->id,
            'mapel_id' => $matematika->id,
            'kelas_id' => $kelas->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'kkm' => 80,
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('pengajaran', ['guru_id' => $guru->id, 'mapel_id' => $matematika->id, 'kkm' => 80]);
    }

    public function test_guru_dengan_mapel_nonaktif_tidak_bisa_dipasangkan_mapel_aktif_lain(): void
    {
        $this->actingAs($this->buatAdmin());

        $guru = $this->buatGuru();
        $kelas = $this->buatKelas();
        $kelasLain = $this->buatKelas('XI.1', 'XI');
        $pkn = $this->buatMapel('PKN', false);
        $matematika = $this->buatMapel('Matematika', true);
        // Guru ini hanya mengampu PKN pada daftar pengajaran (di luar 5 fokus).
        $this->buatPengajaran($guru, $pkn, $kelas);

        // Halaman menampilkan nama mapel guru sebagai teks (bukan dropdown),
        // dengan PKN terdaftar sebagai mapel non-aktif pada peta guru.
        $this->get(route('admin.dashboard', ['tab' => 'pengajaran']))
            ->assertOk()
            ->assertDontSee('<select name="mapel_id"', false)
            ->assertSee('"nama":"PKN","aktif":false', false);

        // Mapel aktif lain (Matematika) ditolak karena tidak sesuai daftar guru.
        $this->post(route('admin.pengajaran.store'), [
            'guru_id' => $guru->id,
            'mapel_id' => $matematika->id,
            'kelas_id' => $kelas->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'kkm' => 75,
        ])->assertSessionHasErrors('mapel_id');
        $this->assertDatabaseMissing('pengajaran', ['guru_id' => $guru->id, 'mapel_id' => $matematika->id]);

        // PKN sendiri juga ditolak karena di luar 5 mapel fokus e-learning.
        $this->post(route('admin.pengajaran.store'), [
            'guru_id' => $guru->id,
            'mapel_id' => $pkn->id,
            'kelas_id' => $kelasLain->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'kkm' => 75,
        ])->assertSessionHasErrors('mapel_id');
        $this->assertDatabaseMissing('pengajaran', ['guru_id' => $guru->id, 'mapel_id' => $pkn->id, 'kelas_id' => $kelasLain->id]);
    }

    public function test_dashboard_siswa_menampilkan_jumlah_dan_semua_tugas(): void
    {
        $guru = $this->buatGuru();
        $kelas = $this->buatKelas();
        $matematika = $this->buatMapel('Matematika', true);
        $kimia = $this->buatMapel('Kimia', true);
        $pengajaranMatematika = $this->buatPengajaran($guru, $matematika, $kelas);
        $pengajaranKimia = $this->buatPengajaran($guru, $kimia, $kelas);
        $siswa = $this->buatSiswa($kelas, '1001', 'Budi');

        \App\Models\Materi::create([
            'pengajaran_id' => $pengajaranMatematika->id,
            'pertemuan' => 1,
            'judul' => 'Materi Satu',
        ]);
        Kuis::create([
            'pengajaran_id' => $pengajaranMatematika->id,
            'judul' => 'Kuis Satu',
            'durasi_menit' => 30,
            'jadwal_mulai' => now()->subMinutes(5),
            'jadwal_selesai' => now()->addHour(),
        ]);
        Tugas::create([
            'pengajaran_id' => $pengajaranMatematika->id,
            'judul' => 'Tugas Matematika Satu',
            'batas_waktu' => now()->addDay(),
        ]);
        Tugas::create([
            'pengajaran_id' => $pengajaranKimia->id,
            'judul' => 'Tugas Kimia Satu',
            'batas_waktu' => now()->addDays(2),
        ]);

        $this->actingAs($siswa->user);

        // Dashboard default (Beranda): kartu jumlah + semua tugas lintas mapel.
        $this->get(route('siswa.dashboard'))
            ->assertOk()
            ->assertSee('Tugas menunggu')
            ->assertSee('Kuis terdekat')
            ->assertSee('Mata pelajaran')
            ->assertSee('Materi tersedia')
            ->assertSee('Tugas menunggu dikumpulkan')
            ->assertSee('2 tugas')
            ->assertSee('Tugas Matematika Satu')
            ->assertSee('Tugas Kimia Satu')
            ->assertSee('Mata Pelajaran Saya');
    }

    public function test_admin_dapat_mengedit_data_master(): void
    {
        $this->actingAs($this->buatAdmin());

        $guru = $this->buatGuru('T01');
        $this->put(route('admin.guru.update', $guru), [
            'kode_guru' => 'T01',
            'nama' => 'Guru Revisi',
            'nip' => '12345',
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('guru', ['id' => $guru->id, 'nama' => 'Guru Revisi', 'nip' => '12345']);
        $this->assertDatabaseHas('users', ['id' => $guru->user_id, 'name' => 'Guru Revisi']);

        $kelasLama = $this->buatKelas('XII.1', 'XII');
        $kelasBaru = $this->buatKelas('XI.2', 'XI');
        $siswa = $this->buatSiswa($kelasLama, '1001', 'Budi');
        $this->put(route('admin.siswa.update', $siswa), [
            'nis' => '1001',
            'nama' => 'Budi Revisi',
            'kelas_id' => $kelasBaru->id,
            'jenis_kelamin' => 'P',
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('siswa', ['id' => $siswa->id, 'nama' => 'Budi Revisi', 'kelas_id' => $kelasBaru->id, 'jenis_kelamin' => 'P']);

        $this->put(route('admin.kelas.update', $kelasLama), [
            'nama_kelas' => 'XII.9',
            'tingkat' => 'XII',
            'wali_kelas_id' => $guru->id,
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('kelas', ['id' => $kelasLama->id, 'nama_kelas' => 'XII.9', 'wali_kelas_id' => $guru->id]);
    }

    public function test_durasi_kuis_ditegakkan_di_server(): void
    {
        $guru = $this->buatGuru();
        $kelas = $this->buatKelas();
        $matematika = $this->buatMapel('Matematika', true);
        $pengajaran = $this->buatPengajaran($guru, $matematika, $kelas);
        $siswa = $this->buatSiswa($kelas, '1001', 'Budi');

        $bankSoal = BankSoal::create([
            'guru_id' => $guru->id,
            'mapel_id' => $matematika->id,
            'jenis' => 'pilihan_ganda',
            'pertanyaan' => '2 + 2 = ?',
            'opsi_a' => '4',
            'opsi_b' => '3',
            'opsi_c' => '5',
            'opsi_d' => '6',
            'kunci_jawaban' => 'A',
        ]);
        $kuis = Kuis::create([
            'pengajaran_id' => $pengajaran->id,
            'judul' => 'Kuis Durasi',
            'durasi_menit' => 5,
            'jadwal_mulai' => now()->subMinute(),
            'jadwal_selesai' => now()->addHour(),
        ]);
        $soal = SoalKuis::create(['kuis_id' => $kuis->id, 'bank_soal_id' => $bankSoal->id, 'bobot' => 10]);

        $this->actingAs($siswa->user);

        // Membuka halaman kuis mencatat waktu mulai di server, belum dianggap selesai.
        $this->get(route('siswa.kuis.show', $kuis))->assertOk();
        $this->assertDatabaseHas('hasil_kuis', [
            'kuis_id' => $kuis->id,
            'siswa_id' => $siswa->id,
            'selesai_pada' => null,
        ]);
        $this->assertNull(\App\Services\NilaiService::rataKuis($pengajaran->id, $siswa->id));

        // Lewat durasi 5 menit + toleransi: pengumpulan ditolak server.
        $this->travel(7)->minutes();
        $this->post(route('siswa.kuis.submit', $kuis), ['jawaban' => [$soal->id => 'A']])
            ->assertSessionHasErrors('kuis');
        $this->assertDatabaseHas('hasil_kuis', [
            'kuis_id' => $kuis->id,
            'siswa_id' => $siswa->id,
            'selesai_pada' => null,
        ]);

        // Membuka lagi setelah waktu habis -> otomatis dikumpulkan dengan jawaban tersimpan (kosong).
        $this->get(route('siswa.kuis.show', $kuis))->assertRedirect(route('siswa.kuis.show', $kuis));
        $this->assertDatabaseMissing('hasil_kuis', [
            'kuis_id' => $kuis->id,
            'siswa_id' => $siswa->id,
            'selesai_pada' => null,
        ]);
        $this->assertEquals(0.0, \App\Services\NilaiService::rataKuis($pengajaran->id, $siswa->id));
    }

    public function test_ekspor_rekap_wali_tidak_mengisi_nilai_untuk_komponen_belum_lengkap(): void
    {
        $guru = $this->buatGuru();
        $kelas = $this->buatKelas();
        $kelas->update(['wali_kelas_id' => $guru->id]);
        $matematika = $this->buatMapel('Matematika', true);
        $pengajaran = $this->buatPengajaran($guru, $matematika, $kelas);
        $siswa = $this->buatSiswa($kelas, '1001', 'Budi');

        // Hanya UTS yang terisi -> komponen belum lengkap; nilai_akhir di DB 0.
        Nilai::create([
            'pengajaran_id' => $pengajaran->id,
            'siswa_id' => $siswa->id,
            'nilai_uts' => 80,
            'nilai_akhir' => 0,
        ]);

        $this->actingAs($guru->user);
        $response = $this->get(route('guru.rekapWali.export'));
        $response->assertOk();

        $tmp = tempnam(sys_get_temp_dir(), 'rekap_wali_test_') . '.xlsx';
        file_put_contents($tmp, $response->getContent());
        $zip = new ZipArchive();
        $this->assertTrue($zip->open($tmp) === true);
        $sheet = (string) $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        @unlink($tmp);

        $this->assertStringContainsString('Budi', $sheet);
        // Kolom C = Matematika, D = Rata-rata; keduanya harus kosong, bukan 0.
        $this->assertStringNotContainsString('<c r="C2"', $sheet);
        $this->assertStringNotContainsString('<c r="D2"', $sheet);
    }

    public function test_admin_bisa_tambah_dan_hapus_mapel_yang_tidak_dipakai(): void
    {
        $this->actingAs($this->buatAdmin());

        $this->buatMapel('Fisika', false);
        $this->get(route('admin.dashboard', ['tab' => 'mapel']))
            ->assertOk()
            ->assertSee('Tambah Mata Pelajaran')
            ->assertSee('Fisika')
            ->assertSee('Hapus');

        $this->post(route('admin.mapel.store'), [
            'nama_mapel' => 'Sejarah Indonesia',
            'kkm' => 75,
        ])->assertSessionHas('success');
        $baru = Mapel::where('nama_mapel', 'Sejarah Indonesia')->firstOrFail();
        $this->assertFalse((bool) $baru->aktif_elearning);

        $this->delete(route('admin.mapel.destroy', $baru))->assertSessionHas('success');
        $this->assertDatabaseMissing('mapel', ['id' => $baru->id]);

        // Mapel yang masih dipakai pengajaran tidak boleh dihapus atau dinonaktifkan namanya.
        $guru = $this->buatGuru();
        $kelas = $this->buatKelas();
        $matematika = $this->buatMapel('Matematika', true);
        $this->buatPengajaran($guru, $matematika, $kelas);

        $this->delete(route('admin.mapel.destroy', $matematika))->assertSessionHas('error');
        $this->assertDatabaseHas('mapel', ['id' => $matematika->id]);

        $this->post(route('admin.mapel.update', $matematika), [
            'nama_mapel' => 'Matematika Peminatan',
            'kkm' => 75,
        ])->assertSessionHasErrors('nama_mapel');
        $this->assertDatabaseHas('mapel', ['id' => $matematika->id, 'nama_mapel' => 'Matematika', 'aktif_elearning' => true]);
    }
}
