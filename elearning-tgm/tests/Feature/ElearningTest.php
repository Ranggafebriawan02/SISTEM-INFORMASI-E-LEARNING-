<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ElearningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
    }

    private function loginSebagai(string $username, string $password = '123456'): void
    {
        $this->post('/login', ['username' => $username, 'password' => $password]);
        $this->assertAuthenticated();
    }

    public function test_login_berhasil_untuk_semua_role_dan_gagal_untuk_password_salah(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => '123456'])->assertRedirect('/');
        $this->assertAuthenticated();

        $this->post('/logout');
        $this->assertGuest();

        $this->from('/')->post('/login', ['username' => 'admin', 'password' => 'salah'])
            ->assertRedirect('/')
            ->assertSessionHasErrors('login');
        $this->assertGuest();

        $this->loginSebagai('4D');
        $this->get('/')->assertOk()->assertSee('Dashboard Guru');
    }

    public function test_halaman_login_tidak_lagi_mengisi_kredensial_secara_otomatis(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('value="4D"', false)
            ->assertDontSee('value="123456"', false);
    }

    public function test_siswa_tidak_bisa_menjalankan_aksi_guru_atau_admin(): void
    {
        $this->loginSebagai('2024001');
        $guru = DB::table('guru')->where('kode_guru', '4D')->first();

        $this->post('/guru/tambah-materi', [
            'id_pengampu' => 3,
            'judul' => 'Hack',
            'file_atau_teks' => 'Hack',
        ])->assertForbidden();

        $this->post('/admin/tambah-guru', [
            'kode_guru' => 'ZZ',
            'nama_guru' => 'Hack',
        ])->assertForbidden();

        $this->post('/guru/update-kkm', ['id_pengampu' => 3, 'kkm' => 10])->assertForbidden();
        $this->assertDatabaseMissing('materi', ['judul' => 'Hack']);
    }

    public function test_guru_tidak_bisa_mengubah_pengampu_milik_guru_lain(): void
    {
        $this->loginSebagai('4D'); // pengampu Matematika = id_pengampu 3

        $this->post('/guru/tambah-materi', [
            'id_pengampu' => 1, // milik guru 3C (Bahasa Indonesia)
            'judul' => 'Materi Ilegal',
            'file_atau_teks' => 'Isi',
        ])->assertForbidden();

        $this->post('/guru/update-kkm', ['id_pengampu' => 1, 'kkm' => 10])->assertForbidden();

        $this->assertDatabaseMissing('materi', ['judul' => 'Materi Ilegal']);
        $this->assertDatabaseHas('pengampu_mapel', ['id_pengampu' => 1, 'kkm' => 75]);

        // Guru Bahasa Indonesia (3C) mencoba memberi remedial untuk rekap siswa milik pengampu Matematika (4D)
        $this->post('/logout');
        $this->loginSebagai('3C');
        $this->post('/guru/beri-remedial', ['id_rekap' => 2, 'tugas_remedial' => 'X'])->assertForbidden();
        $this->assertDatabaseMissing('remedial', ['tugas_remedial' => 'X']);
    }

    public function test_siswa_tidak_bisa_membaca_materi_atau_mengumpulkan_tugas_kelas_lain(): void
    {
        $this->loginSebagai('2024001');

        // Buat pengampu & materi untuk kelas lain (XII.1) langsung di DB
        $kelasLain = DB::table('kelas')->insertGetId(['nama_kelas' => 'XII.9', 'id_wali_kelas' => null]);
        $guru = DB::table('guru')->where('kode_guru', '4D')->first();
        $ta = DB::table('tahun_ajaran')->where('is_active', true)->first();

        $pengampuLain = DB::table('pengampu_mapel')->insertGetId([
            'id_guru' => $guru->id_guru,
            'id_mapel' => 3,
            'id_kelas' => $kelasLain,
            'id_tahun_ajaran' => $ta->id_tahun_ajaran,
            'kkm' => 75,
        ]);
        $materiLain = DB::table('materi')->insertGetId([
            'id_pengampu' => $pengampuLain,
            'judul' => 'Materi Kelas Lain',
            'file_atau_teks' => 'Rahasia',
        ]);
        $tugasLain = DB::table('tugas')->insertGetId([
            'id_pengampu' => $pengampuLain,
            'judul' => 'Tugas Kelas Lain',
            'deadline' => now()->addDay(),
        ]);

        $this->post('/siswa/baca-materi', ['id_materi' => $materiLain])->assertForbidden();
        $this->post('/siswa/kumpul-tugas', [
            'id_tugas' => $tugasLain,
            'file_jawaban' => UploadedFile::fake()->create('jawaban.pdf', 100, 'application/pdf'),
        ])->assertForbidden();

        $this->assertDatabaseMissing('progres_materi', ['id_materi' => $materiLain]);
        $this->assertDatabaseMissing('pengumpulan_tugas', ['id_tugas' => $tugasLain]);
    }

    public function test_kuis_dinilai_otomatis_sekali_dan_rekap_nilai_diperbarui(): void
    {
        $this->loginSebagai('2024002'); // Budi: belum mengerjakan kuis, nilai tugas 66

        $soals = DB::table('soal_kuis')->where('id_kuis', 1)->orderBy('id_soal')->get();
        $jawaban = [];
        foreach ($soals as $s) {
            $jawaban[$s->id_soal] = $s->kunci_jawaban;
        }

        $this->post('/siswa/submit-kuis', ['id_kuis' => 1, 'jawaban' => $jawaban])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('hasil_kuis', [
            'id_kuis' => 1,
            'id_siswa' => 2,
            'skor_otomatis' => 100,
        ]);

        // Nilai akhir = (66 + 100) / 2 = 83
        $rekap = DB::table('rekap_nilai')->where('id_siswa', 2)->where('id_pengampu', 3)->first();
        $this->assertEquals(100, (float) $rekap->rata_kuis);
        $this->assertEquals(83, (float) $rekap->nilai_akhir);
        $this->assertEquals('tuntas', $rekap->status_tuntas);

        // Percobaan kedua harus ditolak, skor tidak berubah
        $this->post('/siswa/submit-kuis', ['id_kuis' => 1, 'jawaban' => []])->assertSessionHasErrors('kuis');
        $this->assertSame(1, DB::table('hasil_kuis')->where('id_kuis', 1)->where('id_siswa', 2)->count());
        $this->assertEquals(100, (float) DB::table('hasil_kuis')->where('id_kuis', 1)->where('id_siswa', 2)->value('skor_otomatis'));
    }

    public function test_update_kkm_menghitung_ulang_status_ketuntasan(): void
    {
        $this->loginSebagai('4D');

        $this->post('/guru/update-kkm', ['id_pengampu' => 3, 'kkm' => 90])->assertRedirect();

        $this->assertDatabaseHas('pengampu_mapel', ['id_pengampu' => 3, 'kkm' => 90]);
        // Ahmad (88) & Citra (91)
        $this->assertEquals('wajib_remedial', DB::table('rekap_nilai')->where('id_siswa', 1)->value('status_tuntas'));
        $this->assertEquals('tuntas', DB::table('rekap_nilai')->where('id_siswa', 3)->value('status_tuntas'));
    }

    public function test_alur_remedial_dari_pengumpulan_sampai_nilai_akhir_diperbarui(): void
    {
        Storage::fake('public');
        $remedial = DB::table('remedial')
            ->join('rekap_nilai', 'remedial.id_rekap', '=', 'rekap_nilai.id_rekap')
            ->where('rekap_nilai.id_siswa', 2)
            ->select('remedial.*')
            ->first();

        // 1. Siswa mengumpulkan file remedial
        $this->loginSebagai('2024002');
        $this->post('/siswa/kumpul-remedial', [
            'id_remedial' => $remedial->id_remedial,
            'file_jawaban' => UploadedFile::fake()->create('remedial.pdf', 200, 'application/pdf'),
        ])->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('remedial', ['id_remedial' => $remedial->id_remedial, 'status' => 'dikumpulkan']);
        $this->post('/logout');

        // 2. Guru menilai remedial
        $this->loginSebagai('4D');
        $this->post('/guru/nilai-remedial', [
            'id_remedial' => $remedial->id_remedial,
            'nilai_remedial' => 85,
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('remedial', [
            'id_remedial' => $remedial->id_remedial,
            'status' => 'selesai',
            'nilai_remedial' => 85,
        ]);

        $rekap = DB::table('rekap_nilai')->where('id_siswa', 2)->where('id_pengampu', 3)->first();
        $this->assertEquals(85, (float) $rekap->nilai_akhir);
        $this->assertEquals('tuntas', $rekap->status_tuntas);
    }

    public function test_guru_tidak_bisa_menilai_remedial_yang_belum_dikumpulkan(): void
    {
        $this->loginSebagai('4D');
        $remedial = DB::table('remedial')->where('status', 'ditugaskan')->first();

        $this->post('/guru/nilai-remedial', [
            'id_remedial' => $remedial->id_remedial,
            'nilai_remedial' => 90,
        ])->assertSessionHasErrors('remedial');

        $this->assertDatabaseHas('remedial', ['id_remedial' => $remedial->id_remedial, 'status' => 'ditugaskan']);
    }

    public function test_guru_dapat_menambah_soal_ke_kuis_yang_sudah_ada(): void
    {
        $this->loginSebagai('4D');
        $jumlahAwal = DB::table('soal_kuis')->where('id_kuis', 1)->count();

        $this->post('/guru/tambah-kuis', [
            'id_pengampu' => 3,
            'id_kuis' => 1,
            'pertanyaan' => 'Soal tambahan?',
            'opsi_a' => 'A',
            'opsi_b' => 'B',
            'opsi_c' => 'C',
            'opsi_d' => 'D',
            'kunci_jawaban' => 'A',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame($jumlahAwal + 1, DB::table('soal_kuis')->where('id_kuis', 1)->count());
        $this->assertSame(1, DB::table('kuis')->count());
    }

    public function test_guru_dapat_menambah_dan_menghapus_soal_tugas(): void
    {
        $this->loginSebagai('guru matematika');
        $tugas = DB::table('tugas')->where('judul', 'Latihan Soal Persamaan Kuadrat')->first();
        $jumlahAwal = DB::table('soal_tugas')->where('id_tugas', $tugas->id_tugas)->count();

        $this->post('/guru/tambah-soal-tugas', [
            'id_tugas' => $tugas->id_tugas,
            'pertanyaan' => 'Tentukan himpunan penyelesaian dari x² - 9 = 0.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame($jumlahAwal + 1, DB::table('soal_tugas')->where('id_tugas', $tugas->id_tugas)->count());
        $soal = DB::table('soal_tugas')->where('pertanyaan', 'Tentukan himpunan penyelesaian dari x² - 9 = 0.')->first();

        $this->post('/guru/hapus-soal-tugas', ['id_soal_tugas' => $soal->id_soal_tugas])
            ->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseMissing('soal_tugas', ['id_soal_tugas' => $soal->id_soal_tugas]);
    }

    public function test_guru_tidak_bisa_menambah_soal_ke_tugas_guru_lain(): void
    {
        $this->loginSebagai('guru bahasa indonesia'); // tugas Matematika milik guru 4D
        $tugas = DB::table('tugas')->where('judul', 'Latihan Soal Persamaan Kuadrat')->first();

        $this->post('/guru/tambah-soal-tugas', [
            'id_tugas' => $tugas->id_tugas,
            'pertanyaan' => 'Soal ilegal',
        ])->assertForbidden();

        $this->assertDatabaseMissing('soal_tugas', ['pertanyaan' => 'Soal ilegal']);
    }

    public function test_halaman_guru_menampilkan_daftar_siswa_dan_soal_tugas(): void
    {
        $this->loginSebagai('guru matematika');

        $this->get('/?tab=siswa')
            ->assertOk()
            ->assertSee('Daftar Siswa')
            ->assertSee('Ahmad Fauzi');

        $this->get('/?tab=tugas')
            ->assertOk()
            ->assertSee('Isi Soal Tugas')
            ->assertSee('Tentukan akar-akar dari persamaan');
    }

    public function test_admin_dapat_menambah_guru_kelas_mapel_dan_siswa(): void
    {
        $this->loginSebagai('admin');

        $this->post('/admin/tambah-guru', [
            'kode_guru' => '26X',
            'nama_guru' => 'Guru Baru, S.Pd',
            'tugas_tambahan' => 'Wali Kelas XI.2',
        ])->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('guru', ['kode_guru' => '26X', 'nama_guru' => 'Guru Baru, S.Pd']);
        $this->assertDatabaseHas('users', ['username' => '26X', 'role' => 'guru']);

        $this->post('/admin/tambah-kelas', ['nama_kelas' => 'XI.2'])->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('kelas', ['nama_kelas' => 'XI.2']);

        $this->post('/admin/tambah-mapel', ['nama_mapel' => 'Sejarah', 'kkm_default' => 75])->assertRedirect();
        $this->assertDatabaseHas('mata_pelajaran', ['nama_mapel' => 'Sejarah']);

        $kelasId = DB::table('kelas')->where('nama_kelas', 'XI.2')->value('id_kelas');
        $this->post('/admin/tambah-siswa', [
            'nis' => '2024999',
            'nama_siswa' => 'Siswa Baru',
            'id_kelas' => $kelasId,
        ])->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('siswa', ['nis' => '2024999', 'nama_siswa' => 'Siswa Baru']);
        $this->assertDatabaseHas('users', ['username' => '2024999', 'role' => 'siswa']);
    }

    public function test_siswa_hanya_melihat_materi_dan_tugas_kelasnya_sendiri(): void
    {
        $this->loginSebagai('2024001');

        $this->get('/?tab=materi')
            ->assertOk()
            ->assertSee('Bab 1: Persamaan dan Fungsi Kuadrat')
            ->assertSee('Teks Prosedur Kompleks');

        $this->get('/?tab=tugas')->assertOk()->assertSee('Latihan Soal Persamaan Kuadrat');
        $this->get('/?tab=kuis')->assertOk()->assertSee('Kuis Harian: Akar Persamaan Kuadrat');
        $this->get('/?tab=nilai')->assertOk()->assertSee('Tuntas');
    }

    public function test_halaman_guru_dan_admin_tampil_untuk_role_yang_tepat(): void
    {
        $this->loginSebagai('4D');
        $this->get('/')->assertOk()->assertSee('Rekap Nilai Otomatis');
        $this->post('/logout');

        $this->loginSebagai('admin');
        $this->get('/')->assertOk()->assertSee('Dashboard Admin / Guru TIK');
        $this->get('/')->assertSee('Daftar Siswa');
    }

    public function test_ekspor_nilai_hanya_untuk_pengampu_milik_guru_sendiri(): void
    {
        $this->loginSebagai('4D');

        $response = $this->get('/guru/ekspor-nilai?id_pengampu=3');
        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->get('/guru/ekspor-nilai?id_pengampu=1')->assertForbidden();
    }
}
