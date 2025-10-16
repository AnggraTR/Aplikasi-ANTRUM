<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class Pemanggilan extends Component
{
    public array $availableLokets = [];
    public int $selectedLoket = 1;

    public string $filterService = 'Semua';
    public ?string $toast = null;

    public function mount(): void
    {
        $loketNumbers = DB::table('lokets')->orderBy('number')->pluck('number')->all();
        $this->availableLokets = array_map('intval', $loketNumbers);
        $this->selectedLoket = $this->availableLokets[0] ?? 1;
    }

    public function getServicesProperty(): array
    {
        $names = DB::table('services')->orderBy('name')->pluck('name')->all();
        array_unshift($names, 'Semua');
        return $names;
    }

    public function getFilteredQueuesProperty(): array
    {
        $query = DB::table('queues')
            ->join('services', 'services.id', '=', 'queues.service_id')
            ->select('queues.id', 'queues.ticket', 'services.name as service', 'queues.doctor_name as doctor', 'queues.jaminan', 'queues.status', 'queues.recall_count');

        if ($this->filterService !== 'Semua') {
            $query->where('services.name', $this->filterService);
        }

        $query->whereIn('queues.status', ['waiting', 'called', 'recalled']);

        return $query->orderBy('queues.id')->get()->map(fn ($r) => [
            'id' => (int) $r->id,
            'ticket' => $r->ticket,
            'service' => $r->service,
            'doctor' => $r->doctor,
            'jaminan' => $r->jaminan,
            'status' => $r->status,
            'recall_count' => (int) $r->recall_count,
        ])->all();
    }

    public function setLoket(int $loket): void
    {
        if (!in_array($loket, $this->availableLokets, true)) return;
        $this->selectedLoket = $loket;
        $this->toast = "Loket diubah ke Loket {$loket}.";
    }

    public function called(int $queueId, int $loketId): void
    {
        $this->toast = null;

        $resolvedLoketId = DB::table('lokets')->where('number', $loketId)->value('id');
        if (!$resolvedLoketId) {
            $this->toast = "Loket {$loketId} tidak ditemukan. Pastikan data loket sudah ada.";
            return;
        }

        $row = DB::table('queues')->where('id', $queueId)->first();
        if (!$row) return;

        DB::table('queues')->where('id', $queueId)->update([
            'status' => 'called',
            'called_at' => now(),
            'loket_id' => $resolvedLoketId,
        ]);

        $serviceName = DB::table('services')->where('id', $row->service_id)->value('name') ?? 'Layanan';
        $this->updateDisplay($serviceName, $row->ticket);

        $this->toast = "Memanggil {$row->ticket} di Loket {$this->selectedLoket}.";
    }

    public function recall(int $queueId, int $loketId): void
    {
        $this->toast = null;

        $resolvedLoketId = DB::table('lokets')->where('number', $loketId)->value('id');
        if (!$resolvedLoketId) {
            $this->toast = "Loket {$loketId} tidak ditemukan. Pastikan data loket sudah ada.";
            return;
        }

        $row = DB::table('queues')->where('id', $queueId)->first();
        if (!$row) return;

        DB::table('queues')->where('id', $queueId)->update([
            'status' => 'recalled',
            'called_at' => now(),
            'recall_count' => DB::raw('recall_count + 1'),
            'loket_id' => $resolvedLoketId,
        ]);

        $serviceName = DB::table('services')->where('id', $row->service_id)->value('name') ?? 'Layanan';
        $this->updateDisplay($serviceName, $row->ticket);

        $this->toast = "Memanggil ulang {$row->ticket} di Loket {$this->selectedLoket}.";
    }

    public function finish(int $queueId): void
    {
        $this->toast = null;

        $row = DB::table('queues')->where('id', $queueId)->first();
        if (!$row) return;

        DB::table('queues')->where('id', $queueId)->update([
            'status' => 'finished',
            'cancelled_at' => now(),
        ]);

        $this->toast = "Menandai {$row->ticket} sebagai selesai.";
    }

    protected function updateDisplay(string $service, string $ticket): void
    {
        Cache::put("loket:{$this->selectedLoket}", [
            'service' => $service,
            'current' => $ticket,
        ]);
    }

    public function render()
    {
        return view('livewire.pemanggilan', [
            'services' => $this->services,
            'availableLokets' => $this->availableLokets,
        ]);
    }
}
