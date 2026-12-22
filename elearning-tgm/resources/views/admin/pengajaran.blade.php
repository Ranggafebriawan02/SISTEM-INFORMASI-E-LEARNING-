{{-- Halaman: Pembagian Mengajar --}}
    <div class="{{ $card }} p-5 space-y-4">
      <h3 class="font-bold text-slate-800">Pembagian Guru - Mapel - Kelas</h3>

      <form method="POST" action="{{ route('admin.pengajaran.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @csrf
        <div>
          <label for="pengajaran-guru" class="block text-xs font-semibold text-slate-600 mb-1.5">Guru</label>
          <select name="guru_id" id="pengajaran-guru" class="w-full">
            @foreach($gurus as $g)
              <option value="{{ $g->id }}" {{ (string) old('guru_id') === (string) $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
            @endforeach
          </select>
        </div>
        <div class="sm:col-span-1 lg:col-span-2">
          <span class="block text-xs font-semibold text-slate-600 mb-1.5">Mata pelajaran</span>
          <div id="pengajaran-mapel" class="w-full min-h-[44px] rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm flex flex-wrap items-center gap-2">
            <span id="pengajaran-mapel-teks" class="text-slate-500">Pilih guru terlebih dahulu</span>
          </div>
        </div>
        <input type="hidden" name="mapel_id" id="pengajaran-mapel-id" value="{{ old('mapel_id') }}" />
        <div>
          <label for="pengajaran-kelas" class="block text-xs font-semibold text-slate-600 mb-1.5">Kelas</label>
          <select name="kelas_id" id="pengajaran-kelas" class="w-full">
            @foreach($kelass as $k)
              <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="pengajaran-tahun" class="block text-xs font-semibold text-slate-600 mb-1.5">Tahun ajaran</label>
          <select name="tahun_ajaran_id" id="pengajaran-tahun" class="w-full">
            @foreach($tahunAjarans as $ta)
              <option value="{{ $ta->id }}">{{ $ta->tahun }} ({{ $ta->semester }})</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="pengajaran-kkm" class="block text-xs font-semibold text-slate-600 mb-1.5">KKM</label>
          <input type="number" id="pengajaran-kkm" name="kkm" value="75" min="0" max="100" class="w-full" />
        </div>
        <div class="sm:col-span-2 lg:col-span-3 flex justify-end">
          <button type="submit" class="btn-primary">Simpan Pembagian</button>
        </div>
      </form>
      <p class="text-xs text-slate-500">Pilih guru terlebih dahulu — nama mata pelajaran yang diampu guru tersebut langsung muncul di kotaknya (bukan dropdown). Bila guru belum memiliki daftar mapel, mapel aktif ditampilkan sebagai pilihan yang dapat diklik.</p>
      <script>
        (function () {
          var guruSelect = document.getElementById('pengajaran-guru');
          var box = document.getElementById('pengajaran-mapel');
          var hidden = document.getElementById('pengajaran-mapel-id');
          if (!guruSelect || !box || !hidden) return;
          var perGuru = @json($mapelPerGuru ?? []);
          var semuaAktif = @json($mapelAktifList ?? []);

          function chip(mapel, terpilih) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = mapel.nama + (mapel.aktif ? '' : ' (di luar 5 fokus)');
            btn.style.cssText = 'border-radius:9999px;padding:2px 10px;font-size:11px;font-weight:600;border:1px solid #cbd5e1;background:#fff;color:#334155;cursor:pointer;';
            if (terpilih) {
              btn.style.background = '#4F46E5';
              btn.style.color = '#fff';
              btn.style.borderColor = '#4F46E5';
            }
            if (!mapel.aktif) {
              btn.disabled = true;
              btn.style.cursor = 'not-allowed';
              btn.style.opacity = '.55';
            }
            btn.addEventListener('click', function () {
              hidden.value = mapel.id;
              render();
            });
            return btn;
          }

          function render() {
            var daftar = perGuru[guruSelect.value] || [];
            var nilaiLama = hidden.value;
            box.innerHTML = '';

            if (daftar.length) {
              var kandidatAktif = daftar.filter(function (m) { return m.aktif; });
              // Nilai terkirim: pilihan lama bila masih milik guru & aktif,
              // bila tidak ada mapel aktif -> mapel pertama guru (server akan
              // menolaknya dengan pesan "di luar 5 fokus").
              var tetapValid = kandidatAktif.some(function (m) { return String(m.id) === String(nilaiLama); });
              hidden.value = tetapValid ? nilaiLama : String((kandidatAktif[0] || daftar[0]).id);

              if (!kandidatAktif.length) {
                var teks = document.createElement('span');
                teks.className = 'font-semibold text-slate-700';
                teks.textContent = daftar.map(function (m) { return m.nama; }).join(', ');
                var ket = document.createElement('span');
                ket.className = 'text-[10px] text-slate-400';
                ket.textContent = '(di luar 5 fokus e-learning)';
                box.appendChild(teks);
                box.appendChild(ket);
                return;
              }

              daftar.forEach(function (m) {
                box.appendChild(chip(m, String(m.id) === String(hidden.value)));
              });
            } else {
              // Guru belum punya daftar mapel: tawarkan semua mapel aktif sebagai pilihan.
              var valid = semuaAktif.some(function (m) { return String(m.id) === String(nilaiLama); });
              hidden.value = valid ? nilaiLama : String((semuaAktif[0] || {}).id || '');
              semuaAktif.forEach(function (m) {
                box.appendChild(chip(m, String(m.id) === String(hidden.value)));
              });
              if (!semuaAktif.length) {
                box.textContent = 'Belum ada mapel aktif.';
              }
            }
          }

          guruSelect.addEventListener('change', function () {
            hidden.value = '';
            render();
          });
          render();
        })();
      </script>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="bg-slate-50 border-b">
            <tr>
              <th class="{{ $th }}">Guru</th>
              <th class="{{ $th }}">Mapel</th>
              <th class="{{ $th }}">Kelas</th>
              <th class="{{ $th }}">Periode</th>
              <th class="{{ $th }}">KKM</th>
              <th class="{{ $th }}">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            @forelse($pengajarans as $p)
              <tr>
                <td class="{{ $td }}">{{ $p->guru->nama ?? '-' }}</td>
                <td class="{{ $td }}">{{ $p->mapel->nama_mapel ?? '-' }}</td>
                <td class="{{ $td }}">{{ $p->kelas->nama_kelas ?? '-' }}</td>
                <td class="{{ $td }}">
                  @if($p->tahunAjaran)
                    {{ $p->tahunAjaran->tahun }} ({{ $p->tahunAjaran->semester }})
                  @else
                    -
                  @endif
                </td>
                <td class="{{ $td }}">{{ $p->kkm }}</td>
                <td class="{{ $td }}">
                  <form method="POST" action="{{ route('admin.pengajaran.destroy', $p) }}" onsubmit="{{ $confirmHapus }}">
                    @csrf @method('DELETE')
                    <button class="{{ $btnDel }}">Hapus</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="p-4 text-center text-slate-500">Belum ada pembagian mengajar.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
