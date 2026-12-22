{{-- Halaman: Dashboard --}}
        <div class="space-y-6">
            {{-- Card Timeline di bagian atas --}}
            <div class="card">
                <div class="px-5 sm:px-7 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-semibold text-lg text-slate-900">Lini Masa (Timeline)</h2>
                        <p class="text-xs text-slate-500">Tugas baru, jadwal kuis, dan batas waktu pengumpulan terdekat.</p>
                    </div>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                        {{ $timeline->count() }} Agenda
                    </span>
                </div>
                <div class="p-4 sm:p-6">
                    @if($timeline->count())
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                            @foreach($timeline as $item)
                                <a href="{{ $item['url'] }}" class="rounded-xl border border-slate-200 bg-white p-4 hover:border-indigo-500 transition flex flex-col justify-between gap-3">
                                    <div class="space-y-1.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full border {{ $item['badge'] }}">{{ $item['jenis'] }}</span>
                                            <span class="text-[11px] text-slate-500">{{ $item['label_waktu'] }}</span>
                                        </div>
                                        <h3 class="font-semibold text-sm text-slate-900">{{ $item['judul'] }}</h3>
                                        <p class="text-xs text-slate-500">{{ $item['mapel'] }}</p>
                                    </div>
                                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs">
                                        <span class="font-semibold text-slate-700">{{ $item['status'] }}</span>
                                        <span class="text-indigo-600 font-semibold">Buka</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-500 text-center py-4">Belum ada tugas atau kuis pada lini masa.</p>
                    @endif
                </div>
            </div>

            {{-- Ringkasan Tugas: Belum Dikerjakan & Sudah Dikumpulkan --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="card overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                        <h3 class="font-semibold text-slate-900">Tugas Belum Dikerjakan</h3>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">{{ $tugasBelum->count() }}</span>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse($tugasBelum->take(5) as $t)
                            <a href="{{ route('siswa.dashboard', ['tab' => 'mapel', 'pengajaran' => $t->pengajaran->id]) }}"
                               class="flex flex-wrap items-center justify-between gap-2 px-5 sm:px-6 py-3.5 hover:bg-slate-50">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $t->judul }}</p>
                                    <p class="text-xs text-slate-500">{{ $t->pengajaran->mapel->nama_mapel }}</p>
                                </div>
                                <span class="text-xs text-amber-700 font-medium">Batas: {{ $fmtWaktu($t->batas_waktu) }}</span>
                            </a>
                        @empty
                            <p class="px-6 py-5 text-sm text-slate-500">Semua tugas sudah dikumpulkan.</p>
                        @endforelse
                    </div>
                </div>

                <div class="card overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                        <h3 class="font-semibold text-slate-900">Tugas Sudah Dikumpulkan</h3>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">{{ $tugasSudah->count() }}</span>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse($tugasSudah->take(5) as $t)
                            @php $kumpul = $t->pengumpulan->first(); @endphp
                            <a href="{{ route('siswa.dashboard', ['tab' => 'mapel', 'pengajaran' => $t->pengajaran->id]) }}"
                               class="flex flex-wrap items-center justify-between gap-2 px-5 sm:px-6 py-3.5 hover:bg-slate-50">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $t->judul }}</p>
                                    <p class="text-xs text-slate-500">{{ $t->pengajaran->mapel->nama_mapel }}</p>
                                </div>
                                <span class="text-xs font-semibold {{ $kumpul->status === 'terlambat' ? 'text-red-600' : 'text-emerald-700' }}">
                                    {{ $kumpul->nilai !== null ? 'Sudah Dinilai (' . $kumpul->nilai . ')' : strtoupper(str_replace('_', ' ', $kumpul->status)) }}
                                </span>
                            </a>
                        @empty
                            <p class="px-6 py-5 text-sm text-slate-500">Belum ada tugas yang dikumpulkan.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Daftar Mata Pelajaran yang Sedang Ditempuh --}}
            <div class="card">
                <div class="px-5 sm:px-7 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="font-semibold text-lg text-slate-900">Mata Pelajaran Sedang Ditempuh</h2>
                    <a href="{{ route('siswa.dashboard', ['tab' => 'mapel']) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat semua</a>
                </div>
                <div class="p-4 sm:p-7 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @forelse($pengajaranList as $p)
                        @php $pr = $progres[$p->id]; @endphp
                        <a href="{{ route('siswa.dashboard', ['tab' => 'mapel', 'pengajaran' => $p->id]) }}"
                           class="card overflow-hidden block hover:border-indigo-500 transition">
                            <div class="h-28 {{ $cover[$loop->index % 3] }}" style="background-image:repeating-linear-gradient(45deg,rgba(255,255,255,.18) 0 14px,transparent 14px 28px)"></div>
                            <div class="p-4 sm:p-5">
                                <h3 class="font-semibold text-slate-900">{{ $p->mapel->nama_mapel }}</h3>
                                <p class="text-sm text-slate-500 mt-0.5">{{ $p->guru->nama }}</p>
                                <p class="text-xs text-slate-500">{{ $siswa->kelas->nama_kelas }} • {{ $p->tahunAjaran->semester }}</p>
                                <div class="h-1.5 rounded-full bg-slate-200 mt-3">
                                    <div class="h-1.5 rounded-full bg-indigo-600" style="width: {{ $pr['persen'] }}%"></div>
                                </div>
                                <p class="text-xs text-slate-500 mt-2">
                                    {{ $pr['total'] ? 'selesai ' . $pr['persen'] . '%' : 'belum ada tugas atau kuis' }}
                                </p>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full text-sm text-slate-500 text-center py-6">
                            Belum ada mata pelajaran untuk kelas Anda.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Akses Cepat Rapor Siswa --}}
            <div class="card px-5 sm:px-7 py-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-base text-slate-900">Rapor Hasil Belajar</h2>
                    <p class="text-xs text-slate-500">Lihat dan cetak rekap nilai rapor Anda untuk seluruh mata pelajaran fokus.</p>
                </div>
                <a href="{{ route('siswa.rapor.show') }}" class="btn-primary btn-sm">Lihat Rapor</a>
            </div>
        </div>
