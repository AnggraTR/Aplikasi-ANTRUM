<div>
    <section class="container mx-auto px-4 py-8">
        <div class="flex items-start justify-between gap-6">
            <div>
                <h2 class="text-2xl md:text-3xl font-bold tracking-tight text-blue-900">Poliklinik BPJS</h2>
                <p class="mt-2 text-blue-600">Pilih poli untuk melihat daftar dokter & kuota.</p>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($clinics as $c)
                <button wire:click="selectClinic('{{ $c['slug'] }}')"
                        class="group relative overflow-hidden rounded-2xl bg-blue-100 p-6 ring-1 ring-blue-200 hover:bg-blue-200 transition text-left">
                    <div class="absolute -top-24 -right-24 h-52 w-52 rounded-full bg-gradient-to-tr {{ $c['gradient'] }} opacity-30 blur-2xl group-hover:opacity-60"></div>
                    <div class="flex items-center justify-between">
                        <div class="text-lg font-semibold text-blue-900">{{ $c['name'] }}</div>
                        <span class="text-xs px-2 py-1 rounded-full bg-blue-500/10 text-blue-700 ring-1 ring-blue-500/30">BPJS</span>
                    </div>
                </button>
            @endforeach
        </div>

        @php
            $current = collect($clinics)->firstWhere('slug', $selectedClinic);
        @endphp

        <div class="mt-8">
            <h3 class="text-lg font-semibold text-blue-900">
                Dokter di {{ $current['name'] ?? '—' }}
            </h3>

            <div class="mt-4 space-y-4">
                @forelse ($doctors as $d)
                    <div class="rounded-xl bg-blue-100 ring-1 ring-blue-200 p-4 flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-blue-900">{{ $d['name'] }}</span>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-blue-500/10 text-blue-700 ring-1 ring-blue-500/30">BPJS</span>
                            </div>
                            <div class="text-sm text-blue-600 mt-1">{{ $d['schedule'] }}</div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="text-sm text-blue-600">
                                Kuota: <span class="font-semibold">{{ $d['quota_remaining'] }} / {{ $d['quota_total'] }}</span>
                            </div>
                            <button
                                wire:click="ambilAntrian({{ $d['id'] }})"
                                @if ($d['quota_remaining'] <= 0) disabled @endif
                                class="px-3 py-1.5 rounded-md {{ $d['quota_remaining'] > 0 ? 'bg-blue-600 hover:bg-blue-500' : 'bg-blue-300' }} text-white text-sm">
                                + Ambil Antrian
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="text-blue-600 text-sm">Belum ada dokter aktif untuk poli ini.</div>
                @endforelse
            </div>
        </div>

        @if ($toast)
            <div class="fixed bottom-6 right-6 px-4 py-3 rounded-lg bg-blue-100/80 ring-1 ring-blue-200 text-blue-900">
                {{ $toast }}
            </div>
        @endif
    </section>
</div>
