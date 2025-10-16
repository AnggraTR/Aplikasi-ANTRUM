<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\PoliklinikBpjs;
use App\Models\Service;
use App\Models\Queue;

class AntrianBpjs extends Component
{
    public array $clinics = [];
    public ?string $selectedClinic = null;
    public array $doctors = [];
    public ?string $toast = null;

    public function mount()
    {
        // Ambil daftar clinic unik
        $this->clinics = PoliklinikBpjs::where('is_active', true)
            ->select('clinic_slug', 'clinic_name', 'clinic_icon', 'clinic_gradient')
            ->distinct()
            ->orderBy('clinic_name')
            ->get()
            ->map(fn ($c) => [
                'slug' => $c->clinic_slug,
                'name' => $c->clinic_name,
                'icon' => $c->clinic_icon ?? 'internis',
                'gradient' => $c->clinic_gradient ?? 'from-emerald-500 to-cyan-500',
            ])
            ->all();

        $this->selectedClinic = $this->clinics[0]['slug'] ?? null;
        $this->loadDoctors();
    }

    public function selectClinic(string $slug)
    {
        $this->selectedClinic = $slug;
        $this->toast = null;
        $this->loadDoctors();
    }

    protected function loadDoctors(): void
    {
        if (!$this->selectedClinic) {
            $this->doctors = [];
            return;
        }

        $this->doctors = PoliklinikBpjs::where('clinic_slug', $this->selectedClinic)
            ->where('is_active', true)
            ->where('doctor_name', '!=', '—') // abaikan baris card-only
            ->orderBy('doctor_name')
            ->get()
            ->map(fn ($d) => [
                'id' => (int) $d->id,
                'name' => $d->doctor_name,
                'schedule' => $d->schedule,
                'type' => $d->type,
                'quota_total' => (int) $d->quota_total,
                'quota_remaining' => (int) $d->quota_remaining,
            ])
            ->all();
    }

    public function ambilAntrian(int $doctorId): void
    {
        $doc = PoliklinikBpjs::find($doctorId);
        if (!$doc || $doc->quota_remaining <= 0) {
            return;
        }

        // Cari service untuk BPJS; fallback ke Rawat Jalan (rj)
        $serviceId = Service::where('code', 'bpjs')->value('id')
            ?? Service::where('code', 'rj')->value('id');

        if (!$serviceId) {
            $this->toast = 'Service untuk BPJS/Rawat Jalan belum tersedia.';
            return;
        }

        // Tentukan nomor tiket berikutnya untuk service ini
        $last = Queue::where('service_id', $serviceId)->orderByDesc('id')->first();
        $next = 1;
        if ($last && preg_match('/(\d+)$/', $last->ticket, $m)) {
            $next = ((int) $m[1]) + 1;
        }

        $prefix = strtoupper(Service::find($serviceId)->code ?? 'BPJS');
        $ticket = $prefix . '-' . str_pad($next, 3, '0', STR_PAD_LEFT);

        Queue::create([
            'ticket' => $ticket,
            'service_id' => $serviceId,
            // loket_id null sampai dipanggil di halaman Pemanggilan
            'doctor_name' => $doc->doctor_name,
            'jaminan' => 'BPJS',
            'status' => 'waiting',
            'recall_count' => 0,
        ]);

        // Kurangi kuota dan refresh daftar dokter
        $doc->decrement('quota_remaining');
        $this->loadDoctors();

        $this->toast = "Berhasil ambil antrian {$ticket} untuk {$doc->doctor_name} ({$doc->type}).";
    }

    public function render()
    {
        return view('livewire.antrian-bpjs');
    }
}
