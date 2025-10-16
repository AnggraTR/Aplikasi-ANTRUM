<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoketSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $serviceIds = DB::table('services')->pluck('id', 'code'); // code => id

        $map = [
            1 => ['code' => 'cs',      'label' => 'Customer Service'],
            2 => ['code' => 'rj',      'label' => 'Rawat Jalan'],
            3 => ['code' => 'kasir',   'label' => 'Kasir'],
            4 => ['code' => 'farmasi', 'label' => 'Farmasi'],
            5 => ['code' => 'lab',     'label' => 'Laboratorium'],
            6 => ['code' => 'rad',     'label' => 'Radiologi'],
        ];

        $rows = [];
        foreach ($map as $number => $def) {
            $serviceId = $serviceIds[$def['code']] ?? null;
            if (!$serviceId) continue;

            $rows[] = [
                'number' => $number,
                'service_id' => $serviceId,
                'label' => $def['label'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('lokets')->upsert($rows, ['number'], ['service_id','label','is_active','updated_at']);
    }
}