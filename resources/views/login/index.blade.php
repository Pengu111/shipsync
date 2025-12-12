<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - ShipSync</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Vite assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center">

    <div class="w-full max-w-md">
        {{-- Logo + title --}}
        <div class="flex flex-col items-center mb-6">
            <div class="flex items-center gap-2">
                <div class="h-9 w-9 rounded-xl bg-[#0B3B91] flex items-center justify-center text-white font-bold text-lg">
                    SS
                </div>
                <span class="font-semibold text-xl text-slate-800">ShipSync</span>
            </div>
            <p class="mt-2 text-sm text-slate-500">Silakan login untuk mengakses dashboard</p>
        </div>

        {{-- Card --}}
        <div class="bg-white shadow-lg shadow-slate-200 rounded-2xl p-6 border border-slate-100">
            {{-- Flash error dari AuthController --}}
            @if (session('error'))
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Validasi Laravel --}}
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Email
                    </label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="block w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800 placeholder-slate-400 outline-none ring-0 transition focus:border-[#0B3B91] focus:bg-white focus:ring-2 focus:ring-[#0B3B91]/20"
                        placeholder="you@example.com"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">
                        Password
                    </label>
                    <input
                        type="password"
                        name="password"
                        required
                        class="block w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800 placeholder-slate-400 outline-none ring-0 transition focus:border-[#0B3B91] focus:bg-white focus:ring-2 focus:ring-[#0B3B91]/20"
                        placeholder="••••••••"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full inline-flex justify-center items-center rounded-lg bg-[#0B3B91] px-3 py-2.5 text-sm font-semibold text-white shadow-md shadow-[#0B3B91]/30 hover:bg-[#092d6a] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-[#0B3B91] transition">
                    Login ke ShipSync
                </button>
                
                <button
                type="button"
                onclick="window.location.href='{{ url('/') }}'"
                class="w-full inline-flex justify-center items-center rounded-lg
                    border border-slate-200 bg-white px-3 py-2.5 text-sm font-semibold
                    text-slate-700 hover:bg-slate-50
                    focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2
                    focus-visible:ring-[#0B3B91] transition">
                ← Kembali ke Beranda
                </button>
            </form>
        </div>


        <p class="mt-4 text-center text-[11px] text-slate-400">
            &copy; {{ date('Y') }} ShipSync. All rights reserved.
        </p>
    </div>

</body>
</html>
