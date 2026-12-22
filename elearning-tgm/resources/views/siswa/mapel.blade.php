{{-- Halaman: Daftar Mata Pelajaran --}}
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
                        @php $pr = $progres[$p->id]; @endphp
                        <a href="{{ route('siswa.dashboard', ['tab' => 'mapel', 'pengajaran' => $p->id]) }}"
                           data-nama="{{ \Illuminate\Support\Str::lower($p->mapel->nama_mapel . ' ' . $p->guru->nama) }}"
                           data-judul="{{ $p->mapel->nama_mapel }}"
                           data-progres="{{ $pr['persen'] }}"
                           class="kursus-card card overflow-hidden block hover:border-indigo-500 transition">
                            <div class="h-32 {{ $cover[$loop->index % 3] }}" style="background-image:repeating-linear-gradient(45deg,rgba(255,255,255,.18) 0 14px,transparent 14px 28px)"></div>
                            <div class="p-4 sm:p-5">
                                <h3 class="font-semibold text-slate-900">{{ $p->mapel->nama_mapel }}</h3>
                                <p class="text-sm text-slate-500 mt-0.5">Guru: {{ $p->guru->nama }}</p>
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
