<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', config('app.name','ShipSync'))</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-dvh bg-[var(--color-bg)] text-[var(--color-ink)] antialiased">
  <div class="flex">
    <x-sidebar />
    <div class="flex-1 min-h-dvh">
      <x-topbar />
      <main class="p-6 md:p-8 space-y-6">@yield('content')</main>
    </div>
  </div>
</body>
</html>
