{{-- Halaman: Daftar Mata Pelajaran --}}
        @php
            // Palet lembut untuk header kartu mapel. Warna dipilih dari hash nama mapel
            // agar stabil saat daftar diurutkan/difilter, bukan dari urutan tampil.
            $paletMapel = [
                ['bg' => 'bg-emerald-100', 'border' => 'border-emerald-200', 'text' => 'text-emerald-900'],
                ['bg' => 'bg-sky-100', 'border' => 'border-sky-200', 'text' => 'text-sky-900'],
                ['bg' => 'bg-violet-100', 'border' => 'border-violet-200', 'text' => 'text-violet-900'],
                ['bg' => 'bg-amber-100', 'border' => 'border-amber-200', 'text' => 'text-amber-900'],
                ['bg' => 'bg-teal-100', 'border' => 'border-teal-200', 'text' => 'text-teal-900'],
                ['bg' => 'bg-slate-100', 'border' => 'border-slate-200', 'text' => 'text-slate-900'],
            ];
        @endphp
        {{-- ===== DAFTAR MATA PELAJARAN ===== --}}
        <div class="card">
            <div class="px-5 sm:px-7 py-4 border-b border-slate-200">
                <h2 class="font-semibold text-lg text-slate-900">Ikhtisar kursus</h2>
            </div>
            <div class="p-4 sm:p-7 space-y-5">
                <div class="flex flex-col sm:flex-row gap-3">
                    <input id="cari-kursus" type="search" placeholder="Cari mata pelajaran atau guru" aria-label="Cari kursus" class="w-full" />
                    <select id="urut-kursus" aria-label="Urutkan kursus" class="sm:w-52">
                        <option value="nama">Urutkan: Nama kursus</option>
                        <option value="progres">Urutkan: Progres</option>
                    </select>
                </div>

                <div id="grid-kursus" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @forelse($pengajaranList as $p)
                        @php
                            $pr = $progres[$p->id];
                            $namaMapel = $p->mapel->nama_mapel;
                            $warna = $paletMapel[sprintf('%u', crc32($namaMapel)) % count($paletMapel)];
                        @endphp
                        <a href="{{ route('siswa.dashboard', ['tab' => 'mapel', 'pengajaran' => $p->id]) }}"
                           data-nama="{{ \Illuminate\Support\Str::lower($namaMapel . ' ' . $p->guru->nama) }}"
                           data-judul="{{ $namaMapel }}"
                           data-progres="{{ $pr['persen'] }}"
                           class="kursus-card card overflow-hidden block hover:border-indigo-500 transition">
                            <div class="min-h-[80px] {{ $warna['bg'] }} border-b {{ $warna['border'] }} px-4 sm:px-5 py-3 flex items-center">
                                <h3 class="font-bold text-base leading-snug line-clamp-2 {{ $warna['text'] }}">{{ $namaMapel }}</h3>
                            </div>
                            <div class="p-4 sm:p-5">
                                <p class="text-sm text-slate-500">Guru: {{ $p->guru->nama }}</p>
                                <p class="text-xs text-slate-500">{{ $siswa->kelas->nama_kelas }} • {{ $p->tahunAjaran->semester }}</p>
                                <div class="h-1.5 rounded-full bg-slate-200 mt-4">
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
        </div>

        <script>
            (function () {
                const grid = document.getElementById('grid-kursus');
                const cari = document.getElementById('cari-kursus');
                const urut = document.getElementById('urut-kursus');
                if (!grid || !cari || !urut) return;

                const kartu = Array.from(grid.querySelectorAll('.kursus-card'));
                function terapkan() {
                    const q = cari.value.trim().toLowerCase();
                    kartu.forEach((k) => {
                        k.style.display = (!q || k.dataset.nama.includes(q)) ? '' : 'none';
                    });
                    kartu
                        .slice()
                        .sort((a, b) => urut.value === 'progres'
                            ? Number(b.dataset.progres) - Number(a.dataset.progres)
                            : a.dataset.judul.localeCompare(b.dataset.judul))
                        .forEach((k) => grid.appendChild(k));
                }

                cari.addEventListener('input', terapkan);
                urut.addEventListener('change', terapkan);
            })();
        </script>
