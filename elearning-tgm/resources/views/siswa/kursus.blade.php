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
                        <div class="border-t border-slate-200">
                            <dl class="px-4 sm:px-5 py-4 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                                <div><dt class="text-xs text-slate-500">Mata pelajaran</dt><dd class="font-medium text-slate-900">{{ $pilih->mapel->nama_mapel }}</dd></div>
                                <div><dt class="text-xs text-slate-500">Guru pengampu</dt><dd class="font-medium text-slate-900">{{ $pilih->guru->nama }}</dd></div>
                                <div><dt class="text-xs text-slate-500">Kelas & Tahun ajaran</dt><dd class="font-medium text-slate-900">{{ $siswa->kelas->nama_kelas }} • {{ $pilih->tahunAjaran->tahun }} ({{ $pilih->tahunAjaran->semester }})</dd></div>
                                <div><dt class="text-xs text-slate-500">KKM</dt><dd class="font-medium text-slate-900">{{ $pilih->kkm }}</dd></div>
                            </dl>

                            @if($tgTanpaPertemuan->count())
                                <div class="border-t border-slate-100">
                                    <div class="px-4 sm:px-5 pt-4 pb-1">
                                        <h3 class="text-xs font-bold uppercase tracking-wide text-slate-500">Tugas</h3>
                                    </div>
                                    <div class="divide-y divide-slate-100">
                                        @include('siswa.kursus-tugas', ['daftarTugas' => $tgTanpaPertemuan])
                                    </div>
                                </div>
                            @endif

                            @if($ksTanpaPertemuan->count())
                                <div class="border-t border-slate-100">
                                    <div class="px-4 sm:px-5 pt-4 pb-1">
                                        <h3 class="text-xs font-bold uppercase tracking-wide text-slate-500">Kuis</h3>
                                    </div>
                                    <div class="divide-y divide-slate-100">
                                        @include('siswa.kursus-kuis', ['daftarKuis' => $ksTanpaPertemuan])
                                    </div>
                                </div>
                            @endif
                        </div>
                    </details>

                    @forelse($nomorPertemuan as $pertemuan)
                        @php
                            $daftarMateri = $mtP[$pertemuan] ?? collect();
                            $daftarTugas = $tgP->where('pertemuan', $pertemuan)->values();
                            $daftarKuis = $ksP->where('pertemuan', $pertemuan)->values();
                            $judulPertemuanIni = $judulPertemuan[$pertemuan] ?? null;
                        @endphp
                        <details class="acc group rounded-xl border border-slate-200 bg-white">
                            <summary class="flex items-center justify-between gap-3 px-4 sm:px-5 min-h-[56px] cursor-pointer list-none font-semibold text-slate-900 [&::-webkit-details-marker]:hidden">
                                <span class="min-w-0">
                                    Pertemuan {{ $pertemuan }}
                                    @if($judulPertemuanIni)
                                        <span class="font-normal text-slate-500">&middot; {{ $judulPertemuanIni }}</span>
                                    @endif
                                </span>
                                <span class="flex items-center gap-3 shrink-0">
                                    <span class="text-xs font-normal text-slate-500">
                                        {{ $daftarMateri->count() }} materi &middot; {{ $daftarTugas->count() }} tugas &middot; {{ $daftarKuis->count() }} kuis
                                    </span>
                                    <svg class="w-5 h-5 text-slate-500 transition group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </span>
                            </summary>

                            <div class="border-t border-slate-200">
                                @if($daftarMateri->count())
                                    <div class="px-4 sm:px-5 pt-4 pb-1">
                                        <h3 class="text-xs font-bold uppercase tracking-wide text-slate-500">Materi</h3>
                                    </div>
                                    <div class="divide-y divide-slate-100">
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
                                @endif

                                @if($daftarTugas->count())
                                    <div class="border-t border-slate-100 px-4 sm:px-5 pt-4 pb-1">
                                        <h3 class="text-xs font-bold uppercase tracking-wide text-slate-500">Tugas</h3>
                                    </div>
                                    <div class="divide-y divide-slate-100">
                                        @include('siswa.kursus-tugas', ['daftarTugas' => $daftarTugas])
                                    </div>
                                @endif

                                @if($daftarKuis->count())
                                    <div class="border-t border-slate-100 px-4 sm:px-5 pt-4 pb-1">
                                        <h3 class="text-xs font-bold uppercase tracking-wide text-slate-500">Kuis</h3>
                                    </div>
                                    <div class="divide-y divide-slate-100">
                                        @include('siswa.kursus-kuis', ['daftarKuis' => $daftarKuis])
                                    </div>
                                @endif

                                @if(!$daftarMateri->count() && !$daftarTugas->count() && !$daftarKuis->count())
                                    <p class="px-4 sm:px-5 py-4 text-sm text-slate-500">Belum ada materi, tugas, atau kuis di pertemuan ini.</p>
                                @endif
                            </div>
                        </details>
                    @empty
                        @if(!$tgTanpaPertemuan->count() && !$ksTanpaPertemuan->count())
                            <div class="rounded-xl border border-dashed border-slate-300 px-5 py-6 text-sm text-slate-500 text-center">
                                Belum ada topik atau materi untuk mata pelajaran ini.
                            </div>
                        @endif
                    @endforelse
                </div>
            </div>

            <script>
                document.querySelectorAll('dialog.modal-popup').forEach(function (dialog) {
                    dialog.addEventListener('click', function (e) {
                        if (e.target === dialog) dialog.close();
                    });
                });
            </script>
