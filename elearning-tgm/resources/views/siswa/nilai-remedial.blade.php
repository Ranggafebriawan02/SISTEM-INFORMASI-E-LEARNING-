{{-- Halaman: Nilai & Remedial --}}
            <div class="space-y-4">
                <div class="card overflow-hidden">
                    <div class="px-5 sm:px-7 py-4 border-b border-slate-200">
                        <h3 class="font-bold text-slate-800">Rekap Nilai – {{ $pilih->mapel->nama_mapel }}</h3>
                        <p class="text-xs text-slate-500">Guru: {{ $pilih->guru->nama }} • KKM {{ $pilih->kkm }}</p>
                        <p class="text-[11px] text-slate-400 mt-1">Nilai Akhir dihitung dari Nilai Tugas, Ulangan Harian, UTS, dan UAS — tampil setelah keempatnya terisi.</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs sm:text-sm">
                            <thead class="bg-slate-50 border-b">
                                <tr>
                                    <th class="px-4 py-3">Nilai Tugas</th>
                                    <th class="px-4 py-3">Ulangan Harian</th>
                                    <th class="px-4 py-3">Tugas Luring</th>
                                    <th class="px-4 py-3">UTS</th>
                                    <th class="px-4 py-3">UAS</th>
                                    <th class="px-4 py-3">Remedial Terbaik</th>
                                    <th class="px-4 py-3">Akhir</th>
                                    <th class="px-4 py-3">KKM</th>
                                    <th class="px-4 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @if($nilaiMapel)
                                    @php
                                        $lengkap = $nilaiMapel->lengkap ?? false;
                                        $tuntas = $lengkap && $nilaiMapel->nilai_akhir >= $pilih->kkm;
                                    @endphp
                                    <tr>
                                        <td class="px-4 py-3">{{ $nilaiMapel->nilai_tugas ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ $nilaiMapel->rata_kuis ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ $nilaiMapel->nilai_tugas_luring ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ $nilaiMapel->nilai_uts ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ $nilaiMapel->nilai_uas ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ $nilaiMapel->remedial_terbaik ?? '-' }}</td>
                                        <td class="px-4 py-3 font-semibold">{{ $lengkap ? $nilaiMapel->nilai_akhir : '-' }}</td>
                                        <td class="px-4 py-3">{{ $pilih->kkm }}</td>
                                        <td class="px-4 py-3">
                                            <span class="text-xs font-semibold {{ !$lengkap ? 'text-slate-500' : ($tuntas ? 'text-emerald-700' : 'text-red-600') }}">
                                                {{ !$lengkap ? 'Belum lengkap' : ($tuntas ? 'Tuntas' : 'Remedial') }}
                                            </span>
                                        </td>
                                    </tr>
                                @else
                                    <tr><td colspan="9" class="p-4 text-center text-slate-500">Belum ada nilai untuk mata pelajaran ini.</td></tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card p-5 space-y-3">
                    <h3 class="font-bold text-slate-800">Tugas Remedial</h3>
                    @forelse($remedialMapel as $rem)
                        @php
                            $badgeRem = match ($rem->status) {
                                'selesai'     => 'bg-emerald-100 text-emerald-700',
                                'dikumpulkan' => 'bg-amber-100 text-amber-700',
                                default       => 'bg-slate-100 text-slate-600',
                            };
                        @endphp
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm space-y-2">
                            <div class="flex flex-wrap justify-between gap-2">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $pilih->mapel->nama_mapel }}</p>
                                    <p class="text-xs text-slate-600">{{ $rem->tugas_remedial }}</p>
                                </div>
                                <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $badgeRem }}">{{ strtoupper($rem->status) }}</span>
                            </div>
                            @if($rem->file_jawaban)
                                <p class="text-xs">File: <a href="{{ asset('storage/' . $rem->file_jawaban) }}" target="_blank" class="text-indigo-600 underline">Lihat jawaban</a></p>
                            @endif
                            @if($rem->nilai_remedial !== null)
                                <p class="text-xs">Nilai remedial: <strong>{{ $rem->nilai_remedial }}</strong></p>
                            @endif
                            <form method="POST" action="{{ route('siswa.remedial.kumpul', $rem) }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row sm:items-start gap-2">
                                @csrf
                                <div class="flex-1 min-w-0">
                                    <input type="file" name="file_jawaban"
                                           data-filepond="tugas" data-filepond-required
                                           class="text-xs border rounded-lg p-2 w-full bg-white" />
                                </div>
                                <button type="submit" class="btn-primary">
                                    <i data-lucide="upload" class="w-4 h-4 mr-1.5" aria-hidden="true"></i>
                                    {{ $rem->file_jawaban ? 'Kumpulkan Ulang' : 'Kumpulkan Jawaban' }}
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Tidak ada tugas remedial yang ditugaskan.</p>
                    @endforelse
                </div>
            </div>
