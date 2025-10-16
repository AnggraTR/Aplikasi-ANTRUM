<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QueueSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $serviceIds = DB::table('services')->pluck('id', 'code');   // code => id
        $loketIds   = DB::table('lokets')->pluck('id', 'number');   // number => id

        $rows = [
            ['ticket' => 'CS-012', 'service_code' => 'cs',      'loket_number' => 1, 'doctor_name' => null, 'jaminan' => null,       'status' => 'waiting'],
            ['ticket' => 'RJ-045', 'service_code' => 'rj',      'loket_number' => 2, 'doctor_name' => null, 'jaminan' => 'Umum',     'status' => 'waiting'],
            ['ticket' => 'K-019',  'service_code' => 'kasir',   'loket_number' => 3, 'doctor_name' => null, 'jaminan' => null,       'status' => 'waiting'],
            ['ticket' => 'F-030',  'service_code' => 'farmasi', 'loket_number' => 4, 'doctor_name' => null, 'jaminan' => null,       'status' => 'waiting'],
            ['ticket' => 'L-007',  'service_code' => 'lab',     'loket_number' => 5, 'doctor_name' => null, 'jaminan' => null,       'status' => 'waiting'],
            ['ticket' => 'R-005',  'service_code' => 'rad',     'loket_number' => 6, 'doctor_name' => null, 'jaminan' => null,       'status' => 'waiting'],
        ];

        $insert = [];
        foreach ($rows as $r) {
            $insert[] = [
                'ticket' => $r['ticket'],
                'service_id' => $serviceIds[$r['service_code']] ?? null,
                'loket_id' => $loketIds[$r['loket_number']] ?? null,
                'doctor_name' => $r['doctor_name'],
                'jaminan' => $r['jaminan'],
                'status' => $r['status'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        $insert = array_filter($insert, fn($x) => $x['service_id'] !== null);
        DB::table('queues')->upsert($insert, ['ticket'], ['service_id','loket_id','doctor_name','jaminan','status','updated_at']);
    }
}