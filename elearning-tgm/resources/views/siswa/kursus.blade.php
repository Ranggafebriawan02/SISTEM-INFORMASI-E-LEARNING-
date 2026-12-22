{{-- Halaman: Isi Kursus --}}
            {{-- ===== ISI KURSUS ===== --}}
            <div class="card">
                <div class="px-5 sm:px-7 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-semibold text-lg text-slate-900">Isi Kursus</h2>
                    <div class="flex items-center gap-3 text-sm text-slate-600">
                        <span>Progres {{ $pr['persen'] }}%</span>
                        <div class="w-28 h-1.5 rounded-full bg-slate-200">
                            <div class="h-1.5 rounded-full bg-indigo-600" style="width: {{ $pr['persen'] }}%"></div>
                        </div>
                    </div>
                </div>

                <div class="p-3 sm:p-7 space-y-3">
                    <details class="acc group rounded-xl border border-slate-200 bg-white">
                        <summary class="flex items-center justify-between gap-3 px-4 sm:px-5 min-h-[56px] cursor-pointer list-none font-semibold text-slate-900 [&::-webkit-details-marker]:hidden">
                            <span>Umum</span>
                            <svg class="w-5 h-5 text-slate-500 transition group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </summary>
                        <dl class="border-t border-slate-200 px-4 sm:px-5 py-4 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                            <div><dt class="text-xs text-slate-500">Mata pelajaran</dt><dd class="font-medium text-slate-900">{{ $pilih->mapel->nama_mapel }}</dd></div>
                            <div><dt class="text-xs text-slate-500">Guru pengampu</dt><dd class="font-medium text-slate-900">{{ $pilih->guru->nama }}</dd></div>
                            <div><dt class="text-xs text-slate-500">Kelas & Tahun ajaran</dt><dd class="font-medium text-slate-900">{{ $siswa->kelas->nama_kelas }} • {{ $pilih->tahunAjaran->tahun }} ({{ $pilih->tahunAjaran->semester }})</dd></div>
                            <div><dt class="text-xs text-slate-500">KKM</dt><dd class="font-medium text-slate-900">{{ $pilih->kkm }}</dd></div>
                        </dl>
                    </details>

                    @forelse($mtP as $pertemuan => $daftarMateri)
                        <details class="acc group rounded-xl border border-slate-200 bg-white">
                            <summary class="flex items-center justify-between gap-3 px-4 sm:px-5 min-h-[56px] cursor-pointer list-none font-semibold text-slate-900 [&::-webkit-details-marker]:hidden">
                                <span>Pertemuan {{ $pertemuan }}</span>
                                <svg class="w-5 h-5 text-slate-500 transition group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </summary>
                            <div class="border-t border-slate-200 divide-y divide-slate-100">
                                @foreach($daftarMateri as $m)
                                    <div class="px-4 sm:px-5 py-4 space-y-2">
                                        <p class="font-semibold text-sm text-slate-900">{{ $m->judul }}</p>
                                        @if($m->deskripsi)
                                            <p class="text-sm text-slate-600">{{ $m->deskripsi }}</p>
                                        @endif
                                        <div class="flex flex-wrap gap-2">
                                            @if($m->file_path)
                                                <a href="{{ asset('storage/' . $m->file_path) }}" target="_blank" download class="btn-primary btn-sm">Unduh Materi</a>
                                            @endif
                                            @if($m->tautan)
                                                <a href="{{ $m->tautan }}" target="_blank" class="btn-ghost !min-h-[36px] !px-3 !text-xs">Buka Tautan</a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </details>
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-300 px-5 py-6 text-sm text-slate-500 text-center">
                            Belum ada topik atau materi untuk mata pelajaran ini.
                        </div>
                    @endforelse

                    @if($tgP->count())
                        <details class="acc group rounded-xl border border-slate-200 bg-white">
                            <summary class="flex items-center justify-between gap-3 px-4 sm:px-5 min-h-[56px] cursor-pointer list-none font-semibold text-slate-900 [&::-webkit-details-marker]:hidden">
                                <span>Tugas</span>
                                <span class="flex items-center gap-3">
                                    @if($semuaTugasSelesai)
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-700">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Selesai
                                        </span>
                                    @else
                                        <span class="text-xs font-normal text-slate-500">Belum selesai</span>
                                    @endif
                                    <svg class="w-5 h-5 text-slate-500 transition group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </span>
                            </summary>
                            <div class="border-t border-slate-200 divide-y divide-slate-100">
                                @foreach($tgP as $t)
                                    @php
                                        $kumpul = $t->pengumpulan->first();
                                        [$statusText, $statusColor] = match (true) {
                                            !$kumpul => ['BELUM MENGUMPULKAN', 'text-amber-700'],
                                            $kumpul->nilai !== null || in_array($kumpul->status, ['dinilai', 'sudah_dinilai'], true) => ['SUDAH DINILAI', 'text-indigo-700'],
                                            $kumpul->status === 'terlambat' => ['TERLAMBAT', 'text-red-600'],
                                            default => ['SUDAH MENGUMPULKAN', 'text-emerald-600'],
                                        };
                                        $batasTugas = \Carbon\Carbon::parse($t->batas_waktu);
                                        $dibukaTugas = $t->created_at ? \Carbon\Carbon::parse($t->created_at) : null;
                                        $waktuKumpul = $kumpul ? \Carbon\Carbon::parse($kumpul->dikumpulkan_pada ?? $kumpul->updated_at ?? $kumpul->created_at) : null;
                                        $terlambat = $kumpul && $waktuKumpul ? ($kumpul->status === 'terlambat' || $waktuKumpul->gt($batasTugas)) : false;
                                        if ($kumpul && $waktuKumpul) {
                                            $selisihTeks = ($terlambat ? 'Terlambat ' : 'Diajukan ')
                                                . $batasTugas->locale('id')->diffForHumans($waktuKumpul, ['absolute' => true, 'parts' => 2])
                                                . ($terlambat ? '' : ' lebih awal');
                                        } elseif ($batasTugas->isFuture()) {
                                            $selisihTeks = 'Sisa waktu ' . $batasTugas->locale('id')->diffForHumans(now(), ['absolute' => true, 'parts' => 2]);
                                        } else {
                                            $selisihTeks = 'Sudah berakhir';
                                        }
                                    @endphp
                                    <div class="px-4 sm:px-5 py-4 space-y-3">
                                        <div class="rounded-lg bg-slate-50 border border-slate-200 p-4 space-y-2.5">
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <p class="font-semibold text-slate-900">{{ $t->judul }}</p>
                                                @if($kumpul)
                                                    <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                        Selesai
                                                    </span>
                                                @else
                                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200">Belum mengumpulkan</span>
                                                @endif
                                            </div>
                                            <div class="border-t border-slate-200 pt-2.5 text-sm text-slate-700 space-y-0.5">
                                                <p><strong class="text-slate-800">Dibuka:</strong> {{ $dibukaTugas?->locale('id')->isoFormat('dddd, D MMMM YYYY, HH:mm') ?? '-' }}</p>
                                                <p><strong class="text-slate-800">Jatuh tempo:</strong> {{ $batasTugas->locale('id')->isoFormat('dddd, D MMMM YYYY, HH:mm') }}</p>
                                            </div>
                                            @if($t->deskripsi)
                                                <p class="text-sm text-slate-600">{{ $t->deskripsi }}</p>
                                            @endif
                                            @if($t->lampiran)
                                                <p class="text-sm">
                                                    <a href="{{ asset('storage/' . $t->lampiran) }}" target="_blank" download class="text-indigo-600 hover:underline">{{ basename($t->lampiran) }}</a>
                                                    <span class="text-slate-400">&bull; {{ $dibukaTugas?->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }}</span>
                                                </p>
                                            @endif
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2">
                                            <button type="button" class="btn-primary" onclick="document.getElementById('dialog-tugas-{{ $t->id }}').showModal()">{{ $kumpul ? 'Edit Pengajuan' : 'Kumpulkan Tugas' }}</button>
                                            @if($kumpul)
                                                <form method="POST" action="{{ route('siswa.tugas.hapusPengumpulan', $t) }}" onsubmit="return confirm('Yakin menghapus pengajuan tugas ini? File yang terkirim akan dihapus.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-ghost !min-h-[44px] !px-3 !text-xs border-red-200 text-red-700 hover:bg-red-50">Hapus Pengajuan</button>
                                                </form>
                                            @endif
                                        </div>

                                        {{-- Popup mengambang: kumpulkan/edit berkas tugas --}}
                                        <dialog id="dialog-tugas-{{ $t->id }}" class="modal-popup rounded-2xl p-0 w-[min(92vw,28rem)] border-0 shadow-2xl backdrop:bg-slate-900/60">
                                            <div class="p-5 sm:p-6">
                                                <div class="flex items-start justify-between gap-3 mb-4">
                                                    <div>
                                                        <h3 class="font-bold text-slate-900">{{ $kumpul ? 'Edit Pengajuan Tugas' : 'Kumpulkan Tugas' }}</h3>
                                                        <p class="text-xs text-slate-500 mt-0.5">{{ $t->judul }} &bull; Jatuh tempo {{ $batasTugas->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }}</p>
                                                    </div>
                                                    <button type="button" onclick="this.closest('dialog').close()" aria-label="Tutup" class="w-9 h-9 shrink-0 flex items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    </button>
                                                </div>
                                                <form method="POST" action="{{ route('siswa.tugas.kumpul', $t) }}" enctype="multipart/form-data" class="space-y-4">
                                                    @csrf
                                                    <div>
                                                        <label class="block text-xs font-semibold text-slate-600 mb-1">Berkas jawaban</label>
                                                        <input type="file" name="file_jawaban" required class="w-full text-sm border border-slate-300 rounded-lg p-2.5 bg-slate-50" />
                                                        <p class="text-[11px] text-slate-400 mt-1">Format PDF, DOC, DOCX, JPG, PNG — maksimal 5MB.</p>
                                                    </div>
                                                    @if($kumpul)
                                                        <p class="text-xs text-slate-500">
                                                            Berkas saat ini: <a href="{{ asset('storage/' . $kumpul->file_path) }}" target="_blank" class="text-indigo-600 hover:underline">{{ basename($kumpul->file_path) }}</a>.
                                                            Memilih berkas baru akan menggantikannya.
                                                        </p>
                                                    @endif
                                                    <div class="flex flex-wrap justify-end gap-2 pt-1">
                                                        <button type="button" class="btn-ghost" onclick="this.closest('dialog').close()">Batal</button>
                                                        <button type="submit" class="btn-primary">{{ $kumpul ? 'Edit Pengajuan' : 'Kumpulkan Tugas' }}</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </dialog>

                                        <div>
                                            <h4 class="text-sm font-semibold text-slate-800 mb-2">Status pengajuan tugas</h4>
                                            <div class="overflow-x-auto rounded-lg border border-slate-200">
                                                <table class="w-full min-w-0">
                                                    <tbody class="divide-y divide-slate-200">
                                                        <tr>
                                                            <th class="w-40 sm:w-52 bg-slate-50 !text-sm !normal-case font-medium text-slate-600">Status pengajuan</th>
                                                            <td class="{{ $kumpul ? ($terlambat ? 'bg-red-100' : 'bg-emerald-100') : 'bg-amber-50' }}">{{ $kumpul ? 'Terkirim dan siap dinilai' : 'Belum terkirim' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="w-40 sm:w-52 bg-slate-50 !text-sm !normal-case font-medium text-slate-600">Status penilaian</th>
                                                            <td>{{ $kumpul && $kumpul->nilai !== null ? 'Sudah dinilai — Nilai: ' . $kumpul->nilai : 'Belum dinilai' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="w-40 sm:w-52 bg-slate-50 !text-sm !normal-case font-medium text-slate-600">Waktu tersisa</th>
                                                            <td class="{{ $kumpul ? ($terlambat ? 'bg-red-100' : 'bg-emerald-100') : ($batasTugas->isFuture() ? '' : 'bg-red-100') }}">{{ $selisihTeks }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="w-40 sm:w-52 bg-slate-50 !text-sm !normal-case font-medium text-slate-600">Terakhir diubah</th>
                                                            <td>{{ $waktuKumpul?->locale('id')->isoFormat('dddd, D MMMM YYYY, HH:mm') ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="w-40 sm:w-52 bg-slate-50 !text-sm !normal-case font-medium text-slate-600">Pengajuan berkas</th>
                                                            <td>
                                                                @if($kumpul)
                                                                    <a href="{{ asset('storage/' . $kumpul->file_path) }}" target="_blank" class="text-indigo-600 hover:underline">{{ basename($kumpul->file_path) }}</a>
                                                                    <span class="text-slate-400">&bull; {{ $waktuKumpul?->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }}</span>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th class="w-40 sm:w-52 bg-slate-50 !text-sm !normal-case font-medium text-slate-600">Komentar pengajuan</th>
                                                            <td>{{ $kumpul?->komentar ?: 'Tidak ada komentar' }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </details>
                    @endif

                    @if($ksP->count())
                        <details class="acc group rounded-xl border border-slate-200 bg-white">
                            <summary class="flex items-center justify-between gap-3 px-4 sm:px-5 min-h-[56px] cursor-pointer list-none font-semibold text-slate-900 [&::-webkit-details-marker]:hidden">
                                <span>Kuis</span>
                                <span class="flex items-center gap-3">
                                    @if($semuaKuisSelesai)
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-700">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Selesai
                                        </span>
                                    @else
                                        <span class="text-xs font-normal text-slate-500">Belum selesai</span>
                                    @endif
                                    <svg class="w-5 h-5 text-slate-500 transition group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </span>
                            </summary>
                            <div class="border-t border-slate-200 divide-y divide-slate-100">
                                @foreach($ksP as $k)
                                    @php
                                        $hasil            = $k->hasilKuis->first();
                                        $belumMulai       = now()->lt($k->jadwal_mulai);
                                        $sudahSelesai     = now()->gt($k->jadwal_selesai);
                                        $sedangBerlangsung = !$belumMulai && !$sudahSelesai;
                                    @endphp
                                    <div class="px-4 sm:px-5 py-4 space-y-3">
                                        <div class="rounded-lg bg-slate-50 border border-slate-200 p-4 space-y-2.5">
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <p class="font-semibold text-slate-900">{{ $k->judul }}</p>
                                                @if($hasil)
                                                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">Selesai</span>
                                                @elseif($belumMulai)
                                                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200">Belum Mulai</span>
                                                @elseif($sudahSelesai)
                                                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-red-50 text-red-700 border border-red-200">Berakhir</span>
                                                @else
                                                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200">Berlangsung</span>
                                                @endif
                                            </div>
                                            <div class="border-t border-slate-200 pt-2.5 text-sm text-slate-700 space-y-0.5">
                                                <p><strong class="text-slate-800">Dibuka:</strong> {{ $k->jadwal_mulai?->locale('id')->isoFormat('dddd, D MMMM YYYY, HH:mm') ?? '-' }}</p>
                                                <p><strong class="text-slate-800">Ditutup:</strong> {{ $k->jadwal_selesai?->locale('id')->isoFormat('dddd, D MMMM YYYY, HH:mm') ?? '-' }}</p>
                                                <p><strong class="text-slate-800">Durasi:</strong> {{ $k->durasi_menit }} menit &bull; {{ $k->soal_kuis_count }} soal</p>
                                            </div>
                                        </div>

                                        <div>
                                            <h4 class="text-sm font-semibold text-slate-800 mb-2">Status kuis</h4>
                                            <div class="overflow-x-auto rounded-lg border border-slate-200">
                                                <table class="w-full min-w-0">
                                                    <tbody class="divide-y divide-slate-200">
                                                        <tr>
                                                            <th class="w-40 sm:w-52 bg-slate-50 !text-sm !normal-case font-medium text-slate-600">Status pengerjaan</th>
                                                            <td class="{{ $hasil ? 'bg-emerald-100' : ($sudahSelesai && !$belumMulai ? 'bg-red-100' : 'bg-amber-50') }}">{{ $hasil ? 'Sudah dikerjakan' : ($belumMulai ? 'Belum dimulai' : ($sudahSelesai ? 'Waktu berakhir — belum dikerjakan' : 'Belum dikerjakan')) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="w-40 sm:w-52 bg-slate-50 !text-sm !normal-case font-medium text-slate-600">Skor akhir</th>
                                                            <td>
                                                                @if($hasil)
                                                                    <strong class="{{ $hasil->skor >= $pilih->kkm ? 'text-emerald-700' : 'text-red-600' }}">{{ number_format($hasil->skor, 2) }}</strong>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th class="w-40 sm:w-52 bg-slate-50 !text-sm !normal-case font-medium text-slate-600">Terakhir diubah</th>
                                                            <td>{{ $hasil?->selesai_pada?->locale('id')->isoFormat('dddd, D MMMM YYYY, HH:mm') ?? '-' }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        @if($hasil)
                                            <a href="{{ route('siswa.kuis.show', $k) }}" class="btn-ghost !min-h-[36px] !px-3 !text-xs">Lihat Hasil</a>
                                        @elseif($sedangBerlangsung)
                                            <a href="{{ route('siswa.kuis.show', $k) }}" class="btn-primary btn-sm">Kerjakan Kuis</a>
                                        @elseif($belumMulai)
                                            <p class="text-xs text-slate-500">Kuis belum dapat dikerjakan.</p>
                                        @else
                                            <p class="text-xs text-red-600">Waktu kuis sudah berakhir dan Anda belum mengerjakan.</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </details>
                    @endif
                </div>
            </div>

            <script>
                document.querySelectorAll('dialog.modal-popup').forEach(function (dialog) {
                    dialog.addEventListener('click', function (e) {
                        if (e.target === dialog) dialog.close();
                    });
                });
            </script>
