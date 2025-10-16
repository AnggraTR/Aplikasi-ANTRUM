<div wire:poll.1s class="min-h-screen bg-blue-50 text-slate-800 px-6 py-8">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-blue-900">Pemanggilan Antrian</h1>
            <p class="text-blue-700">Pilih loket dan lakukan pemanggilan.</p>
        </div>
        <div class="text-sm text-blue-700">
            <div class="px-4 py-2 rounded-xl bg-white/70 ring-1 ring-blue-200 shadow-sm">
                <span class="text-xs text-blue-600">Loket aktif</span>
                <div class="text-lg font-bold text-blue-900">Loket {{ $selectedLoket }}</div>
            </div>
        </div>
    </div>

    <!-- Pilih Loket -->
    <div class="flex flex-wrap gap-3 mb-6">
        @foreach ($availableLokets as $l)
            <button
                wire:key="loket-{{ $l }}"
                x-on:click="$wire.setLoket({{ $l }})"
                type="button"
                class="px-4 py-2 rounded-lg ring-1 ring-blue-200
                       {{ $selectedLoket === $l ? 'bg-blue-600 text-white' : 'bg-white text-blue-800' }}">
                Loket {{ $l }}
            </button>
        @endforeach
    </div>

    <!-- Filter Layanan -->
    <div class="mb-4">
        <label class="block text-sm mb-2 text-blue-800">Filter layanan</label>
        <select wire:model="filterService"
                class="bg-white text-blue-800 ring-1 ring-blue-200 rounded-lg px-3 py-2">
            @foreach ($services as $s)
                <option value="{{ $s }}">{{ $s }}</option>
            @endforeach
        </select>
    </div>

    <!-- Tabel Antrian -->
    <div class="overflow-hidden rounded-xl ring-1 ring-blue-200 bg-white">
        <table class="min-w-full divide-y divide-blue-200">
            <thead class="bg-blue-100">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-blue-900">No. Antrian</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-blue-900">Layanan</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-blue-900">Dokter</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-blue-900">Jaminan</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-blue-900">Status</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-blue-900">Recall</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-blue-900">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-blue-200">
                @foreach ($this->filteredQueues as $q)
                    <tr wire:key="queue-{{ $q['id'] }}">
                        <td class="px-4 py-3 font-bold text-lg tracking-wide text-blue-900">{{ $q['ticket'] }}</td>
                        <td class="px-4 py-3 text-blue-800">{{ $q['service'] }}</td>
                        <td class="px-4 py-3 text-blue-800">{{ $q['doctor'] ?? '-' }}</td>
                        <td class="px-4 py-3 text-blue-800">{{ $q['jaminan'] ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs
                                {{ $q['status'] === 'called' ? 'bg-emerald-100 text-emerald-700 ring-1 ring-emerald-300' :
                                   ($q['status'] === 'recalled' ? 'bg-yellow-100 text-yellow-700 ring-1 ring-yellow-300' :
                                   ($q['status'] === 'cancelled' ? 'bg-rose-100 text-rose-700 ring-1 ring-rose-300' :
                                   'bg-blue-100 text-blue-700 ring-1 ring-blue-300')) }}">  
                                {{ ucfirst($q['status']) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-blue-800">
                            {{ $q['recall_count'] }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <button
                                    type="button"
                                    x-on:click="$wire.called({{ $q['id'] }},{{ $selectedLoket }})"
                                    class="px-3 py-1 rounded-md bg-yellow-500 hover:bg-yellow-400 text-white">
                                    ▶️ Panggil
                                </button>
                                <button
                                    type="button"
                                    x-on:click="$wire.recall({{ $q['id'] }}, {{ $selectedLoket }})"
                                    class="px-3 py-1 rounded-md bg-cyan-600 hover:bg-cyan-500 text-white">
                                    🔁 Ulang
                                </button>
                                <button
                                    type="button"
                                    x-on:click="$wire.finish({{ $q['id'] }})"
                                    class="px-3 py-1 rounded-md bg-emerald-600 hover:bg-emerald-500 text-white">
                                    ✅ Selesai
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($toast)
        <div class="fixed bottom-6 right-6 px-4 py-3 rounded-lg bg-white/90 ring-1 ring-blue-200 text-blue-800">
            {{ $toast }}
        </div>
    @endif
</div>
