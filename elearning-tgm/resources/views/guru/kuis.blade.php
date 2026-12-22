{{-- Halaman: Kuis --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
      <form method="POST" action="{{ route('guru.kuis.store') }}" class="card p-5 space-y-3 h-fit">
        @csrf
        <input type="hidden" name="pengajaran_id" value="{{ $pengajaran?->id }}" />
        <h3 class="font-bold text-slate-800 text-sm">Buat Kuis Baru</h3>
        <input type="text" name="judul" placeholder="Judul Kuis" required class="w-full border rounded-lg px-3 py-2 text-sm" />
        <div>
          <label class="text-xs text-slate-600">Durasi (menit)</label>
          <input type="number" name="durasi_menit" value="30" min="1" max="300" required class="w-full border rounded-lg px-3 py-2 text-sm mt-1" />
        </div>
        <div>
          <label class="text-xs text-slate-600">Jadwal Mulai</label>
          <input type="datetime-local" name="jadwal_mulai" required class="w-full border rounded-lg px-3 py-2 text-sm mt-1" />
        </div>
        <div>
          <label class="text-xs text-slate-600">Jadwal Selesai</label>
          <input type="datetime-local" name="jadwal_selesai" required class="w-full border rounded-lg px-3 py-2 text-sm mt-1" />
        </div>
        <button type="submit" class="btn-primary w-full">Buat Kuis</button>
        <p class="text-[11px] text-slate-400">Setelah dibuat, tambahkan soal dari Bank Soal.</p>
      </form>

      <div class="lg:col-span-2 space-y-4">
        @forelse($kuisList as $k)
          <div class="card p-5 space-y-3 {{ $selectedKuis && $selectedKuis->id === $k->id ? 'ring-2 ring-indigo-600' : '' }}">
            <div class="flex justify-between items-start gap-2">
              <div>
                <h4 class="font-bold text-slate-900">{{ $k->judul }}</h4>
                <p class="text-xs text-slate-500">
                  Durasi: {{ $k->durasi_menit }} menit • Soal: {{ $k->soal_kuis_count }} • Hasil: {{ $k->hasil_kuis_count }}
                </p>
                <p class="text-xs text-slate-500">
                  {{ \Carbon\Carbon::parse($k->jadwal_mulai)->format('d M Y H:i') }} s/d {{ \Carbon\Carbon::parse($k->jadwal_selesai)->format('d M Y H:i') }}
                </p>
              </div>
              <div class="flex items-center gap-2">
                <a href="{{ route('guru.dashboard', ['tab' => 'kuis', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran?->id, 'kuis_id' => $k->id]) }}" class="text-xs text-indigo-700 font-semibold hover:underline">Kelola</a>
                <form method="POST" action="{{ route('guru.kuis.destroy', $k) }}">
                  @csrf @method('DELETE')
                  <button class="text-xs text-red-600 hover:underline">Hapus</button>
                </form>
              </div>
            </div>

            @if($selectedKuis && $selectedKuis->id === $k->id)
              <div class="border-t pt-3 space-y-4">
                <div>
                  <p class="text-xs font-bold text-slate-700 mb-2">Tambah Soal dari Bank Soal ({{ $pengajaran->mapel->nama_mapel }})</p>
                  @if($bankSoalForKuis->count() > 0)
                    <form method="POST" action="{{ route('guru.kuis.soal.store', $selectedKuis) }}" class="flex flex-col sm:flex-row gap-2">
                      @csrf
                      <select name="bank_soal_id" required class="flex-1 border rounded-lg px-3 py-2 text-xs">
                        <option value="">-- Pilih soal --</option>
                        @foreach($bankSoalForKuis as $bs)
                          <option value="{{ $bs->id }}">[{{ $bs->jenis === 'pilihan_ganda' ? 'PG' : 'Isian' }}] {{ \Illuminate\Support\Str::limit($bs->pertanyaan, 80) }}</option>
                        @endforeach
                      </select>
                      <input type="number" name="bobot" value="10" min="1" max="100" required class="w-24 border rounded-lg px-3 py-2 text-xs" placeholder="Bobot" />
                      <button type="submit" class="btn-primary">Tambah</button>
                    </form>
                  @else
                    <p class="text-xs text-slate-500">Tidak ada soal tersedia. Tambahkan soal di menu <strong>Bank Soal</strong> untuk mapel ini.</p>
                  @endif
                </div>

                <div>
                  <p class="text-xs font-bold text-slate-700 mb-2">Daftar Soal Kuis ({{ $selectedKuis->soalKuis->count() }})</p>
                  <div class="space-y-2">
                    @forelse($selectedKuis->soalKuis as $i => $sk)
                      <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs flex justify-between gap-2">
                        <div>
                          <p class="font-semibold text-slate-800">{{ $i + 1 }}. {{ $sk->bankSoal->pertanyaan }}</p>
                          <p class="text-slate-500">Jenis: {{ $sk->bankSoal->jenis === 'pilihan_ganda' ? 'PG' : 'Isian' }} • Bobot: {{ $sk->bobot }} • Kunci: {{ $sk->bankSoal->kunci_jawaban }}</p>
                        </div>
                        <form method="POST" action="{{ route('guru.kuis.soal.destroy', $sk) }}">
                          @csrf @method('DELETE')
                          <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                      </div>
                    @empty
                      <p class="text-xs text-slate-400">Belum ada soal pada kuis ini.</p>
                    @endforelse
                  </div>
                </div>

                <div>
                  <p class="text-xs font-bold text-slate-700 mb-2">Hasil Siswa ({{ $selectedKuis->hasilKuis->count() }})</p>
                  <div class="space-y-2">
                    @forelse($selectedKuis->hasilKuis as $hk)
                      <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <div>
                          <p class="font-semibold text-slate-800">{{ $hk->siswa->nama }} ({{ $hk->siswa->nis }})</p>
                          <p class="text-slate-500">Selesai: {{ $hk->selesai_pada ? \Carbon\Carbon::parse($hk->selesai_pada)->format('d M Y H:i') : '-' }}</p>
                        </div>
                        <div class="text-sm font-bold {{ $hk->skor >= 75 ? 'text-emerald-700' : 'text-red-600' }}">Skor: {{ number_format($hk->skor, 2) }}</div>
                      </div>
                    @empty
                      <p class="text-xs text-slate-400">Belum ada siswa yang mengerjakan kuis ini.</p>
                    @endforelse
                  </div>
                </div>
              </div>
            @endif
          </div>
        @empty
          <div class="card p-6 border-slate-200 text-sm text-slate-500 text-center">Belum ada kuis untuk kelas ini.</div>
        @endforelse
      </div>
    </div>
