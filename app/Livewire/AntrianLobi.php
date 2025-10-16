<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Service;
use App\Models\Queue;

class AntrianLobi extends Component
{
    public array $services = [];
    public ?string $toast = null;

    public function mount()
    {
        // Ambil dari DB dan bentuk sesuai kebutuhan blade
        $this->services = Service::active()
            ->orderBy('name')
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'code' => $s->code,
                    'name' => $s->name,
                    'description' => $s->description,
                    'hours' => $s->hours,
                    'location' => $s->location,
                    'categories' => $s->categories ?? [],
                    'icon' => $s->icon ?? 'cs',
                    'gradient' => $s->gradient ?? 'from-cyan-500 to-teal-500',
                ];
            })
            ->all();
    }

    public function ambilAntrian(int $serviceId, string $jaminan = 'Umum'): void
    {
        $service = Service::find($serviceId);
        if (!$service) {
            $this->toast = 'Layanan tidak ditemukan.';
            return;
        }

        // Tentukan nomor berikutnya dari tiket terakhir layanan ini
        $last = Queue::where('service_id', $serviceId)->orderByDesc('id')->first();
        $next = 1;
        if ($last && preg_match('/(\d+)$/', $last->ticket, $m)) {
            $next = ((int) $m[1]) + 1;
        }

        $prefix = strtoupper($service->code ?? 'Q');
        $ticket = $prefix . '-' . str_pad($next, 3, '0', STR_PAD_LEFT);

        Queue::create([
            'ticket' => $ticket,
            'service_id' => $serviceId,
            'loket_id' => null,
            'doctor_name' => null,
            'jaminan' => $jaminan,
            'status' => 'waiting',
            'recall_count' => 0,
            'created_at' => now(),
        ]);

        $this->toast = "Berhasil ambil antrian {$ticket} untuk {$service->name} ({$jaminan}).";
    }

    public function render()
    {
        return view('livewire.antrian-lobi');
    }
}
