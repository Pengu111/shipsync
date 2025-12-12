<header class="bg-white shadow-[var(--shadow-card)] rounded-b-2xl mx-3 md:mx-6 mt-3 md:mt-6 no-print">
  <div class="px-5 py-3 flex items-center justify-between">

    {{-- Title --}}
    <div class="text-sm text-muted">@yield('title','Dashboard')</div>

    {{-- Right section --}}
    <div class="flex items-center gap-3">

      {{-- Search --}}
      <input class="hidden md:block rounded-lg border border-slate-200 px-3 py-2 text-sm"
             placeholder="Search">

      {{-- User + Logout --}}
      <div class="flex items-center gap-3">

        {{-- Avatar & Name --}}
        <div class="flex items-center gap-2">
          <div class="size-8 rounded-full bg-slate-200"></div>
          <span class="text-sm">
            {{ session('auth_user.name') ?? 'User' }}
          </span>
        </div>

        {{-- Logout Button --}}
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button
            type="submit"
            class="px-3 py-1.5 rounded-lg text-sm bg-red-500 text-white hover:bg-red-600 transition focus:outline-none focus:ring-2 focus:ring-red-300"
          >
            Logout
          </button>
        </form>

      </div>
    </div>

  </div>
</header>
