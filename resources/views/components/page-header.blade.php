@props([
    'title' => 'Title',
    'addRoute' => null,     // kalau mau link biasa
    'addLabel' => null,     // teks tombol
    'emit' => null,         // nama event Alpine opsional, contoh: 'open-create'
])

<div class="p-6">
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-semibold">{{ $title }}</h1>

    @if ($addLabel)
      @if ($emit)
        {{-- Tombol trigger event Alpine --}}
        <button type="button"
          x-on:click="$dispatch('{{ $emit }}')"
          class="inline-block bg-[#0B3B91] text-white px-5 py-2 rounded-lg font-medium hover:bg-[#092E6E] transition">
          {{ $addLabel }}
        </button>
      @elseif ($addRoute)
        {{-- Link biasa --}}
        <a href="{{ route($addRoute) }}"
           class="inline-block bg-[#0B3B91] text-white px-5 py-2 rounded-lg font-medium hover:bg-[#092E6E] transition">
          {{ $addLabel }}
        </a>
      @endif
    @endif
  </div>

  {{ $slot }}
</div>
