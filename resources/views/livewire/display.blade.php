<div wire:poll.2s class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 text-slate-800 px-6 py-8">
    <div class="mb-6 text-center">
        <h1 class="text-4xl font-extrabold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-blue-700 to-indigo-600">Display Antrian</h1>
        <div class="mt-2 h-1 w-24 bg-gradient-to-r from-blue-500 to-indigo-500 mx-auto rounded-full"></div>
    </div>

    <!-- Plasma A -->
    <h2 class="text-2xl font-bold text-blue-600 mb-6 flex items-center">
        <span class="inline-block w-3 h-3 rounded-full bg-blue-500 mr-3"></span>Plasma A
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @for ($i = 1; $i <= 3; $i++)
            @php
                $loket = collect($plasmaA)->firstWhere('loket_id', $i);
            @endphp
            <div wire:key="A-{{ $i }}" class="relative rounded-3xl bg-white/80 backdrop-blur-sm border border-blue-200 p-6 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                @if ($loket)
                    <!-- Corner accent -->
                    <div class="absolute top-0 right-0 w-16 h-16 overflow-hidden rounded-tr-3xl">
                        <div class="absolute transform rotate-45 bg-blue-500 text-white text-xs font-semibold text-center w-24 top-[-20px] right-[-30px] py-1">Aktif</div>
                    </div>

                    <div class="flex items-center justify-between mb-4">
                        <div class="text-2xl font-extrabold text-blue-800">Loket {{ $loket['loket_id'] ?? '-' }}</div>
                        <div class="text-sm px-3 py-1 rounded-full bg-gradient-to-r from-blue-100 to-indigo-100 text-blue-700 font-semibold ring-1 ring-blue-200">
                            {{ $loket['service'] }}
                        </div>
                    </div>

                    <div class="mt-4 text-center">
                        <div class="text-sm uppercase tracking-widest text-slate-500 mb-2">Sedang dipanggil</div>
                        <div class="text-6xl font-black tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-blue-700 to-indigo-600 drop-shadow">
                            {{ $loket['ticket'] }}
                        </div>
                        <div class="mt-3 text-xs font-medium text-slate-500 bg-slate-100 inline-block px-3 py-1 rounded-full">
                            Status: {{ ucfirst($loket['status']) }}
                        </div>
                    </div>

                    <!-- Animated pulse -->
                    <div class="absolute inset-0 rounded-3xl border-2 border-blue-400 opacity-0 animate-pulse pointer-events-none"></div>
                @else
                    <!-- Empty card -->
                    <div class="flex items-center justify-between mb-4">
                        <div class="text-2xl font-extrabold text-blue-800">Loket {{ $i }}</div>
                    </div>
                    <div class="mt-4 text-center text-slate-400">
                        <div class="text-sm uppercase tracking-widest mb-2">Kosong</div>
                        <div class="text-6xl font-black tracking-wider">-</div>
                    </div>
                @endif
            </div>
        @endfor
    </div>

    <!-- Plasma B -->
    <h2 class="text-2xl font-bold text-blue-600 mb-6 mt-12 flex items-center">
        <span class="inline-block w-3 h-3 rounded-full bg-blue-500 mr-3"></span>Plasma B
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @for ($i = 4; $i <= 6; $i++)
            @php
                $loket = collect($plasmaB)->firstWhere('loket_id', $i);
            @endphp
            <div wire:key="B-{{ $i }}" class="relative rounded-3xl bg-white/80 backdrop-blur-sm border border-blue-200 p-6 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                @if ($loket)
                    <!-- Corner accent -->
                    <div class="absolute top-0 right-0 w-16 h-16 overflow-hidden rounded-tr-3xl">
                        <div class="absolute transform rotate-45 bg-blue-500 text-white text-xs font-semibold text-center w-24 top-[-20px] right-[-30px] py-1">Aktif</div>
                    </div>

                    <div class="flex items-center justify-between mb-4">
                        <div class="text-2xl font-extrabold text-blue-800">Loket {{ $loket['loket_id'] ?? '-' }}</div>
                        <div class="text-sm px-3 py-1 rounded-full bg-gradient-to-r from-blue-100 to-indigo-100 text-blue-700 font-semibold ring-1 ring-blue-200">
                            {{ $loket['service'] }}
                        </div>
                    </div>

                    <div class="mt-4 text-center">
                        <div class="text-sm uppercase tracking-widest text-slate-500 mb-2">Sedang dipanggil</div>
                        <div class="text-6xl font-black tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-blue-700 to-indigo-600 drop-shadow">
                            {{ $loket['ticket'] }}
                        </div>
                        <div class="mt-3 text-xs font-medium text-slate-500 bg-slate-100 inline-block px-3 py-1 rounded-full">
                            Status: {{ ucfirst($loket['status']) }}
                        </div>
                    </div>

                    <!-- Animated pulse -->
                    <div class="absolute inset-0 rounded-3xl border-2 border-blue-400 opacity-0 animate-pulse pointer-events-none"></div>
                @else
                    <!-- Empty card -->
                    <div class="flex items-center justify-between mb-4">
                        <div class="text-2xl font-extrabold text-blue-800">Loket {{ $i }}</div>
                    </div>
                    <div class="mt-4 text-center text-slate-400">
                        <div class="text-sm uppercase tracking-widest mb-2">Kosong</div>
                        <div class="text-6xl font-black tracking-wider">-</div>
                    </div>
                @endif
            </div>
        @endfor
    </div>
</div>
