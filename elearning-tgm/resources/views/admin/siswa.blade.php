{{-- Halaman: Data Siswa --}}
    <div class="{{ $card }} p-5 space-y-4">
      <h3 class="font-bold text-slate-800">Data Siswa</h3>

      {{-- Toolbar: pencarian (AJAX) di kiri, jumlah data + tombol tambah di kanan --}}
      <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <form method="GET" action="{{ route('admin.dashboard') }}" id="form-cari-siswa"
              class="flex flex-1 flex-wrap items-center gap-2">
          <input type="hidden" name="tab" value="siswa" />
          <div class="relative w-full sm:w-80">
            <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z" />
            </svg>
            <input type="search" name="q" id="q-siswa" value="{{ $q }}" autocomplete="off"
                   placeholder="Cari NIS / username / nama / kelas..."
                   class="w-full h-11 !pl-9 !pr-3 rounded-lg border border-stone-300 bg-white text-sm text-stone-800 placeholder:text-stone-400" />
          </div>
          <select name="kelas_id" id="kelas-siswa" aria-label="Filter kelas"
                  class="w-full sm:w-44 h-11 rounded-lg border border-stone-300 bg-white px-3 text-sm text-stone-800">
            <option value="">Semua kelas</option>
            @foreach($kelass as $k)
              <option value="{{ $k->id }}" {{ (string) $filterKelasId === (string) $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
            @endforeach
          </select>
          <button type="submit" id="btn-cari-siswa" class="{{ $btnPri }} h-11 px-5 shrink-0">Cari</button>
          <a href="{{ route('admin.dashboard', ['tab' => 'siswa']) }}" id="reset-cari-siswa"
             class="text-xs font-medium text-stone-500 hover:text-brand-700 hover:underline {{ $q !== '' || $filterKelasId ? '' : 'hidden' }}">Reset</a>
        </form>

        <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0">
          <span class="text-xs text-stone-500 whitespace-nowrap">Ditemukan:
            <span id="total-siswa" class="font-semibold text-stone-700 tabular-nums">{{ $siswas->count() }}</span> siswa
          </span>
          <button type="button" id="btn-tambah-siswa"
                  class="{{ $btnPri }} h-11 px-5 shrink-0"
                  aria-expanded="false" aria-controls="form-tambah-siswa">Tambah Siswa</button>
        </div>
      </div>

      <form method="POST" action="{{ route('admin.siswa.store') }}" id="form-tambah-siswa"
            class="hidden grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2 rounded-xl border border-stone-200 bg-stone-50/70 p-3">
        @csrf
        <input type="text" name="nis" placeholder="NIS / NISN" required class="{{ $input }}" />
        <input type="text" name="nama" placeholder="Nama Lengkap" required class="{{ $input }} sm:col-span-2" />
        <select name="kelas_id" class="{{ $input }}">
          @foreach($kelass as $k)
            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
          @endforeach
        </select>
        <select name="jenis_kelamin" class="{{ $input }}">
          <option value="L">Laki-laki</option>
          <option value="P">Perempuan</option>
        </select>
        <button type="submit" class="{{ $btnPri }}">Simpan</button>
      </form>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="bg-slate-50 border-b">
            <tr>
              <th class="{{ $th }}">No</th>
              <th class="{{ $th }}">NIS / NISN</th>
              <th class="{{ $th }}">Username</th>
              <th class="{{ $th }}">Nama Lengkap</th>
              <th class="{{ $th }}">Kelas</th>
              <th class="{{ $th }}">L/P</th>
              <th class="{{ $th }}">Aksi</th>
            </tr>
          </thead>
          <tbody id="siswa-tbody" class="divide-y">
            @include('admin.partials.siswa-rows')
          </tbody>
        </table>
      </div>
    </div>

    <script>
      (function () {
        var form = document.getElementById('form-cari-siswa');
        var input = document.getElementById('q-siswa');
        var select = document.getElementById('kelas-siswa');
        var btnCari = document.getElementById('btn-cari-siswa');
        var reset = document.getElementById('reset-cari-siswa');
        var tbody = document.getElementById('siswa-tbody');
        var total = document.getElementById('total-siswa');
        if (!form || !input || !select || !tbody || !total) return;

        var urlCari = @json(route('admin.siswa.cari'));
        var urlDashboard = @json(route('admin.dashboard'));
        var labelCari = btnCari ? btnCari.textContent : 'Cari';
        var timer = null;
        var controller = null;

        function setLoading(loading) {
          if (!btnCari) return;
          btnCari.disabled = loading;
          btnCari.textContent = loading ? 'Mencari...' : labelCari;
        }

        function perbaruiRiwayat(q, kelasId) {
          var params = new URLSearchParams();
          params.set('tab', 'siswa');
          if (q !== '') params.set('q', q);
          if (kelasId !== '') params.set('kelas_id', kelasId);
          history.replaceState(null, '', urlDashboard + '?' + params.toString());
        }

        function cari() {
          var q = input.value.trim();
          var kelasId = select.value;

          if (controller) controller.abort();
          var ctrl = new AbortController();
          controller = ctrl;

          if (reset) reset.classList.toggle('hidden', q === '' && kelasId === '');
          setLoading(true);

          var params = new URLSearchParams({ q: q, kelas_id: kelasId });
          fetch(urlCari + '?' + params.toString(), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            signal: ctrl.signal
          })
            .then(function (res) {
              if (!res.ok) throw new Error('Gagal memuat data siswa');
              return res.json();
            })
            .then(function (data) {
              tbody.innerHTML = data.html;
              total.textContent = data.total;
              perbaruiRiwayat(q, kelasId);
            })
            .catch(function (err) {
              if (err.name !== 'AbortError') console.error(err);
            })
            .finally(function () {
              if (controller === ctrl) setLoading(false);
            });
        }

        form.addEventListener('submit', function (e) {
          e.preventDefault();
          clearTimeout(timer);
          cari();
        });

        input.addEventListener('input', function () {
          clearTimeout(timer);
          timer = setTimeout(cari, 350);
        });

        select.addEventListener('change', function () {
          clearTimeout(timer);
          cari();
        });

        if (reset) {
          reset.addEventListener('click', function (e) {
            e.preventDefault();
            input.value = '';
            select.value = '';
            clearTimeout(timer);
            cari();
            input.focus();
          });
        }

        // Toggle form tambah siswa
        var btnTambah = document.getElementById('btn-tambah-siswa');
        var formTambah = document.getElementById('form-tambah-siswa');
        if (btnTambah && formTambah) {
          btnTambah.addEventListener('click', function () {
            var akanTampil = formTambah.classList.contains('hidden');
            formTambah.classList.toggle('hidden', !akanTampil);
            formTambah.classList.toggle('grid', akanTampil);
            btnTambah.setAttribute('aria-expanded', akanTampil ? 'true' : 'false');
            if (akanTampil) {
              var firstInput = formTambah.querySelector('input[name="nis"]');
              if (firstInput) firstInput.focus();
            }
          });
        }
      })();
    </script>
