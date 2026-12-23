{{-- Menu bawah khusus HP: navigasi utama dalam jangkauan jempol (guru & siswa) --}}
<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-stone-200 bg-white pb-[env(safe-area-inset-bottom)] shadow-[0_-6px_18px_rgba(28,25,23,0.08)] md:hidden" aria-label="Navigasi bawah">
  <div class="mx-auto flex w-full max-w-xl items-stretch">
    @foreach($menuItems as $item)
      @php $aktifBawah = $tabAktif === $item['tab']; @endphp
      <a href="{{ $dashUrl }}?tab={{ $item['tab'] }}"
         @if($aktifBawah) aria-current="page" @endif
         class="group relative flex min-h-[64px] flex-1 flex-col items-center justify-center gap-0.5 px-1 py-1.5 text-center text-[11px] font-semibold leading-[1.15] transition focus:outline-none focus-visible:bg-brand-50 sm:text-xs {{ $aktifBawah ? 'text-brand-700' : 'text-stone-500 hover:text-stone-900' }}">
        @if($aktifBawah)
          <span class="absolute left-1/2 top-0 h-0.5 w-8 -translate-x-1/2 rounded-full bg-brand-600" aria-hidden="true"></span>
        @endif
        <span class="flex h-7 w-10 items-center justify-center rounded-full transition {{ $aktifBawah ? 'bg-brand-50' : 'group-hover:bg-stone-100' }}">
          <i data-lucide="{{ $item['icon'] }}" class="h-[19px] w-[19px] shrink-0" aria-hidden="true"></i>
        </span>
        <span class="max-w-full">{{ $item['label'] }}</span>
      </a>
    @endforeach
  </div>
</nav>
