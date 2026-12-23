{{-- Daftar tugas siswa (dipakai di dalam accordion pertemuan & bagian Umum) --}}
@foreach($daftarTugas as $t)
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
                        <i data-lucide="check" class="w-3.5 h-3.5" aria-hidden="true"></i>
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
            <button type="button" class="btn-primary" onclick="document.getElementById('dialog-tugas-{{ $t->id }}').showModal()">
                <i data-lucide="{{ $kumpul ? 'pencil' : 'upload' }}" class="w-4 h-4 mr-1.5" aria-hidden="true"></i>
                {{ $kumpul ? 'Edit Pengajuan' : 'Kumpulkan Tugas' }}
            </button>
            @if($kumpul)
                <form method="POST" action="{{ route('siswa.tugas.hapusPengumpulan', $t) }}" onsubmit="return confirm('Yakin menghapus pengajuan tugas ini? File yang terkirim akan dihapus.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-ghost !min-h-[44px] !px-3 !text-xs border-red-200 text-red-700 hover:bg-red-50">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5 mr-1.5" aria-hidden="true"></i>
                        Hapus Pengajuan
                    </button>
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
                        <i data-lucide="x" class="w-5 h-5" aria-hidden="true"></i>
                    </button>
                </div>
                <form method="POST" action="{{ route('siswa.tugas.kumpul', $t) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Berkas jawaban</label>
                        <input type="file" name="file_jawaban"
                               data-filepond="tugas" data-filepond-required
                               class="w-full text-sm border border-slate-300 rounded-lg p-2.5 bg-slate-50" />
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
                        <button type="submit" class="btn-primary">
                            <i data-lucide="{{ $kumpul ? 'save' : 'upload' }}" class="w-4 h-4 mr-1.5" aria-hidden="true"></i>
                            {{ $kumpul ? 'Edit Pengajuan' : 'Kumpulkan Tugas' }}
                        </button>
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
