<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class Display extends Component
{
    public array $lokets = [];
    public int $from = 1;
    public int $to = 3;

    public function mount(?int $from = null, ?int $to = null): void
    {
        // Ambil loket + nama layanan dari DB
        $rows = DB::table('lokets')
            ->join('services', 'services.id', '=', 'lokets.service_id')
            ->select('lokets.id', 'lokets.number', 'lokets.label', 'lokets.service_id', 'services.name as service')
            ->orderBy('lokets.number')
            ->get();

        $this->lokets = $rows->map(fn ($r) => [
            'id' => (int) $r->id,
            'number' => (int) $r->number,
            'label' => $r->label ?? ('Loket ' . $r->number),
            'service_id' => (int) $r->service_id,
            'service' => $r->service ?? 'Layanan',
            'current' => '-', // akan dilengkapi via cache/DB di getter
        ])->all();

        $max = count($this->lokets);
        $fromRaw = $from ?? (request()->query('from') ?? null);
        $toRaw   = $to ?? (request()->query('to') ?? null);

        if ($fromRaw === null && $toRaw === null) {
            $this->from = 1;
            $this->to   = max(1, $max);
        } else {
            $fromParam = (int) ($fromRaw ?? 1);
            $toParam   = (int) ($toRaw ?? ($fromParam + 2));
            $this->from = max(1, min($fromParam, $max));
            $this->to   = max($this->from, min($toParam, $max));
        }
    }

    public function getFilteredLoketsProperty(): array
    {
        // Ambil tiket terbaru (called/recalled) per loket dari DB
        $latest = DB::table('queues')
            ->select('queues.loket_id', 'queues.ticket', 'queues.status', 'queues.called_at', 'queues.id')
            ->whereNotNull('queues.loket_id')
            ->whereIn('queues.status', ['called', 'recalled'])
            ->orderByDesc('queues.called_at')
            ->orderByDesc('queues.id')
            ->get();

        // Pilih satu tiket terbaru per loket
        $byLoket = [];
        foreach ($latest as $row) {
            $lid = (int) $row->loket_id;
            if (!isset($byLoket[$lid])) {
                $byLoket[$lid] = [
                    'ticket' => $row->ticket,
                    'status' => $row->status,
                ];
            }
        }

        // Tampilkan hanya loket 1–6
        $filtered = array_filter($this->lokets, fn ($l) => $l['number'] >= 1 && $l['number'] <= 6);

        // Lengkapi data dengan tiket terakhir per loket (atau '-')
        $merged = array_map(function ($l) use ($byLoket) {
            if (isset($byLoket[$l['id']])) {
                $l['current'] = $byLoket[$l['id']]['ticket'];
                $l['status']  = $byLoket[$l['id']]['status'];
            } else {
                $l['current'] = '-';
                $l['status']  = '-';
            }
            return $l;
        }, $filtered);

        // Range filter final (1–6)
        return array_values(array_filter(
            $merged,
            fn ($l) => $l['number'] >= $this->from && $l['number'] <= $this->to
        ));
    }

    /**
     * Ambil data loket dan tiket terbaru (called/recalled) untuk rentang nomor loket tertentu.
     */
    protected function getPlasma(int $startNumber, int $endNumber): array
    {
        // Ambil tiket terbaru (called/recalled) untuk rentang nomor loket
        $latest = DB::table('queues')
            ->join('lokets', 'lokets.id', '=', 'queues.loket_id')
            ->join('services', 'services.id', '=', 'lokets.service_id')
            ->select(
                'queues.loket_id',
                'lokets.number',
                'lokets.label',
                'services.name as service',
                'queues.ticket',
                'queues.status',
                'queues.called_at'
            )
            ->whereBetween('lokets.number', [$startNumber, $endNumber])
            ->whereIn('queues.status', ['called', 'recalled'])
            ->orderByDesc('queues.called_at')
            ->orderByDesc('queues.id')
            ->get();

        // Pilih satu tiket terbaru per loket
        $byLoket = [];
        foreach ($latest as $row) {
            $lid = (int) $row->loket_id;
            if (!isset($byLoket[$lid])) {
                $byLoket[$lid] = [
                    'id' => $lid,
                    'number' => (int) $row->number,
                    'label' => $row->label ?? ('Loket ' . $row->number),
                    'service' => $row->service ?? 'Layanan',
                    'ticket' => $row->ticket,
                    'status' => $row->status,
                    'loket_id' => $lid,
                ];
            }
        }

        return array_values($byLoket);
        
    }

    public function render()
    {
        return view('livewire.display', [
            'plasmaA' => $this->getPlasma(1, 3),
            'plasmaB' => $this->getPlasma(4, 6),
        ]);
    }
}
