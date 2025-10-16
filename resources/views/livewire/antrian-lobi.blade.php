<section class="container mx-auto px-4 py-8 bg-white">
    <div class="flex items-start justify-between gap-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold tracking-tight text-blue-900">Menu Layanan Area Lobi</h2>
            <p class="mt-2 text-blue-700">Pilih layanan sesuai kebutuhan Anda.</p>
        </div>
        <div class="rounded-xl bg-blue-100 ring-1 ring-blue-200 px-4 py-2 text-xs text-blue-800">
            Rawat Jalan hanya kategori <span class="font-semibold text-emerald-600">Umum</span> dan
            <span class="font-semibold text-amber-600">Asuransi/Perusahaan</span> (tanpa BPJS).
        </div>
    </div>

    @php
        $categoryColors = [
            'Umum' => 'bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200',
            'BPJS' => 'bg-cyan-100 text-cyan-700 ring-1 ring-cyan-200',
            'Asuransi/Perusahaan' => 'bg-amber-100 text-amber-700 ring-1 ring-amber-200',
        ];
    @endphp

    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($services as $s)
            <div class="group relative overflow-hidden rounded-2xl bg-blue-50 p-6 ring-1 ring-blue-200 hover:bg-blue-100 hover:ring-blue-300 transition">
                <div class="absolute -top-24 -right-24 h-52 w-52 rounded-full bg-gradient-to-tr {{ $s['gradient'] }} opacity-20 blur-2xl group-hover:opacity-40"></div>

                <div class="flex items-start gap-4">
                    <div class="inline-flex h-14 w-14 items-center justify-center rounded-xl bg-white ring-1 ring-blue-200 group-hover:bg-blue-50 shrink-0">
                        @switch($s['icon'])
                            @case('igd')
                                <svg class="h-7 w-7 text-fuchsia-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                    <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                                    <path d="M12 7v10M7 12h10" stroke-linecap="round"></path>
                                </svg>
                                @break
                            @case('cs')
                                <svg class="h-7 w-7 text-cyan-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                    <path d="M7 10a5 5 0 0110 0v4M5 14v2a3 3 0 003 3h2" stroke-linecap="round"></path>
                                    <path d="M19 14v2a3 3 0 01-3 3h-2" stroke-linecap="round"></path>
                                </svg>
                                @break
                            @case('kasir')
                                <svg class="h-7 w-7 text-violet-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                    <rect x="2" y="5" width="20" height="14" rx="3"></rect>
                                    <path d="M2 9h20M7 14h3" stroke-linecap="round"></path>
                                </svg>
                                @break
                            @case('ri')
                                <svg class="h-7 w-7 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                    <path d="M3 14h18M6 14v3h12v-3" stroke-linecap="round"></path>
                                    <path d="M8 11a2 2 0 104 0" stroke-linecap="round"></path>
                                </svg>
                                @break
                            @case('rj')
                                <svg class="h-7 w-7 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                    <path d="M7 7a3 3 0 116 0v6" stroke-linecap="round"></path>
                                    <path d="M10 13c0 3-2 5-4 5" stroke-linecap="round"></path>
                                </svg>
                                @break
                            @case('doc')
                                <svg class="h-7 w-7 text-sky-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                    <path d="M6 3h9l5 5v13H6z"></path>
                                    <path d="M9 12l2 2 4-4" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                @break
                        @endswitch
                    </div>

                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-blue-900">{{ $s['name'] }}</h3>
                        <p class="mt-1 text-blue-700 text-sm">{{ $s['description'] }}</p>

                        <div class="mt-3 flex flex-wrap items-center gap-4 text-sm text-blue-700">
                            <span class="inline-flex items-center gap-2">
                                <svg class="h-4 w-4 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 7v6l4 2" stroke-linecap="round"></path>
                                </svg>
                                {{ $s['hours'] }}
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <svg class="h-4 w-4 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M12 21s8-5.5 8-11a8 8 0 10-16 0c0 5.5 8 11 8 11z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                {{ $s['location'] }}
                            </span>
                        </div>

                        <div class="mt-3 flex gap-2 flex-wrap">
                            @foreach ($s['categories'] as $c)
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $categoryColors[$c] ?? 'bg-blue-100 text-blue-700 ring-1 ring-blue-200' }}">
                                    {{ $c }}
                                </span>
                            @endforeach
                        </div>

                        <!-- Tombol ambil antrian berdasarkan kategori -->
                        <div class="mt-4 flex gap-2 flex-wrap">
                            @foreach ($s['categories'] as $c)
                                <button
                                    wire:click="ambilAntrian({{ $s['id'] }}, '{{ $c }}')"
                                    class="px-3 py-1.5 rounded-md bg-cyan-500 hover:bg-cyan-600 text-white text-sm">
                                    Ambil {{ $c }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($toast)
        <div class="fixed bottom-6 right-6 px-4 py-3 rounded-lg bg-blue-100 ring-1 ring-blue-200 text-blue-900">
            {{ $toast }}
        </div>
    @endif
</section>
