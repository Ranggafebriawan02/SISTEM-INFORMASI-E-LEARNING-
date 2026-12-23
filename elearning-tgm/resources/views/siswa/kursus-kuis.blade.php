{{-- Daftar kuis siswa (dipakai di dalam accordion pertemuan & bagian Umum) --}}
@foreach($daftarKuis as $k)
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
