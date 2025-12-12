@props(['title'=>null, 'actions'=>null])
<section class="bg-white rounded-2xl shadow-[var(--shadow-card)]">
  @if($title || $actions)
    <header class="px-5 pt-5 pb-2 flex items-center justify-between">
      @if($title)<h3 class="font-semibold">{{ $title }}</h3>@endif
      {{ $actions }}
    </header>
  @endif
  <div class="p-5">{{ $slot }}</div>
</section>
