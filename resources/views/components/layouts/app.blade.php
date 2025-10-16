<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrum - Sistem Antrian</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    @livewireStyles
</head>
<body class="min-h-screen bg-gradient-to-b from-blue-50 to-white text-slate-800 selection:bg-blue-200 selection:text-blue-900">
    <!-- Header / Brand -->
    <header class="sticky top-0 z-40 backdrop-blur bg-white/80 border-b border-blue-100">
        <nav class="container mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-300 to-blue-500 shadow-lg ring-1 ring-blue-200">
                    <svg class="h-6 w-6 text-white/90" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <rect x="4" y="4" width="16" height="16" rx="4" stroke-width="1.5"></rect>
                        <path d="M12 7v10M7 12h10" stroke-width="1.5" stroke-linecap="round"></path>
                    </svg>
                </span>
                <div class="leading-tight">
                    <span class="block font-semibold tracking-wide text-blue-900">ANTRUM</span>
                    <span class="block text-xs text-blue-600">Antrian Rumah Sakit Ummi</span>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-6">
                <a href="{{ route('antrian-lobi') }}" wire:navigate class="text-blue-700 hover:text-blue-900 transition">Antrian Lobi</a>
                <a href="{{ route('antrian-bpjs') }}" wire:navigate class="text-blue-700 hover:text-blue-900 transition">Antrian BPJS</a>
                <a href="{{ route('display') }}" wire:navigate class="text-blue-700 hover:text-blue-900 transition">Display</a>
                <a href="{{ route('pemanggilan') }}" wire:navigate class="text-blue-700 hover:text-blue-900 transition">Pemanggilan</a>
            </div>
        </nav>
    </header>
        <!-- Slot untuk konten dinamis Livewire -->
        <div class="mt-12">
            {{ $slot }}
        </div>
    </section>

    <footer class="container mx-auto px-4 py-6 text-center text-xs text-blue-400">
        © {{ date('Y') }} RS Ummi • Dibuat dengan Livewire & Tailwind
    </footer>

    @livewireScripts
</body>
</html>
