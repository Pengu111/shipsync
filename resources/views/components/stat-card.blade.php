@props(['title','value','sub'=>null])
<div class="bg-white rounded-2xl shadow-[var(--shadow-card)] p-5">
  <div class="text-sm text-muted">{{ $title }}</div>
  <div class="mt-1 text-2xl font-semibold">{{ $value }}</div>
  @if($sub)<div class="mt-1 text-xs text-emerald-600">{{ $sub }}</div>@endif
</div>
