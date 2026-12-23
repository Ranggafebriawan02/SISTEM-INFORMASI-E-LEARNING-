{{-- Halaman: Reset Password User --}}
    <div class="{{ $card }} p-5 space-y-4">
      <h3 class="font-bold text-slate-800">Manajemen User & Reset Password</h3>

      {{-- Toolbar: pencarian user (AJAX) + jumlah data --}}
      <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" action="{{ route('admin.dashboard') }}" id="form-cari-user"
              class="flex flex-1 flex-wrap items-center gap-2">
          <input type="hidden" name="tab" value="users" />
          <div class="relative w-full sm:w-80">
            <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z" />
            </svg>
            <input type="search" name="q" id="q-user" value="{{ $qUser }}" autocomplete="off"
                   placeholder="Cari username / nama / peran / kelas..."
                   class="w-full h-11 !pl-9 !pr-3 rounded-lg border border-stone-300 bg-white text-sm text-stone-800 placeholder:text-stone-400" />
          </div>
          <button type="submit" id="btn-cari-user" class="{{ $btnPri }} h-11 px-5 shrink-0">Cari</button>
          <a href="{{ route('admin.dashboard', ['tab' => 'users']) }}" id="reset-cari-user"
             class="text-xs font-medium text-stone-500 hover:text-brand-700 hover:underline {{ $qUser !== '' ? '' : 'hidden' }}">Reset</a>
        </form>

        <span class="text-xs text-stone-500 whitespace-nowrap shrink-0">Ditemukan:
          <span id="total-user" class="font-semibold text-stone-700 tabular-nums">{{ $users->count() }}</span> user
        </span>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="bg-slate-50 border-b">
            <tr>
              <th class="{{ $th }}">Username</th>
              <th class="{{ $th }}">Nama</th>
              <th class="{{ $th }}">Kelas</th>
              <th class="{{ $th }}">Peran</th>
              <th class="{{ $th }}">Aksi</th>
            </tr>
          </thead>
          <tbody id="user-tbody" class="divide-y">
            @include('admin.partials.user-rows')
          </tbody>
        </table>
      </div>
    </div>

    <script>
      (function () {
        var form = document.getElementById('form-cari-user');
        var input = document.getElementById('q-user');
        var btnCari = document.getElementById('btn-cari-user');
        var reset = document.getElementById('reset-cari-user');
        var tbody = document.getElementById('user-tbody');
        var total = document.getElementById('total-user');
        if (!form || !input || !tbody || !total) return;

        var urlCari = @json(route('admin.users.cari'));
        var urlDashboard = @json(route('admin.dashboard'));
        var labelCari = btnCari ? btnCari.textContent : 'Cari';
        var timer = null;
        var controller = null;

        function setLoading(loading) {
          if (!btnCari) return;
          btnCari.disabled = loading;
          btnCari.textContent = loading ? 'Mencari...' : labelCari;
        }

        function cari() {
          var q = input.value.trim();

          if (controller) controller.abort();
          var ctrl = new AbortController();
          controller = ctrl;

          if (reset) reset.classList.toggle('hidden', q === '');
          setLoading(true);

          var params = new URLSearchParams({ q: q });
          fetch(urlCari + '?' + params.toString(), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            signal: ctrl.signal
          })
            .then(function (res) {
              if (!res.ok) throw new Error('Gagal memuat data user');
              return res.json();
            })
            .then(function (data) {
              tbody.innerHTML = data.html;
              total.textContent = data.total;
              var url = urlDashboard + '?tab=users' + (q !== '' ? '&q=' + encodeURIComponent(q) : '');
              history.replaceState(null, '', url);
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

        if (reset) {
          reset.addEventListener('click', function (e) {
            e.preventDefault();
            input.value = '';
            clearTimeout(timer);
            cari();
            input.focus();
          });
        }
      })();
    </script>
