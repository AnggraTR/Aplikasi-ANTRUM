<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PoliklinikBpjsSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            // Clinics (cards) tanpa dokter (untuk tampilan grid, isi dokter di bawah)
            ['clinic_slug' => 'anak',    'clinic_name' => 'Poli Anak',   'clinic_icon' => 'anak',    'clinic_gradient' => 'from-sky-500 to-indigo-500', 'doctor_name' => '—', 'schedule' => null, 'quota_total' => 0, 'quota_remaining' => 0, 'type' => 'BPJS'],
            ['clinic_slug' => 'bedah',   'clinic_name' => 'Poli Bedah',  'clinic_icon' => 'bedah',   'clinic_gradient' => 'from-rose-500 to-fuchsia-500', 'doctor_name' => '—', 'schedule' => null, 'quota_total' => 0, 'quota_remaining' => 0, 'type' => 'BPJS'],
            ['clinic_slug' => 'saraf',   'clinic_name' => 'Poli Saraf',  'clinic_icon' => 'saraf',   'clinic_gradient' => 'from-violet-500 to-fuchsia-500', 'doctor_name' => '—', 'schedule' => null, 'quota_total' => 0, 'quota_remaining' => 0, 'type' => 'BPJS'],
            ['clinic_slug' => 'internis','clinic_name' => 'Penyakit Dalam','clinic_icon' => 'internis','clinic_gradient' => 'from-emerald-500 to-cyan-500','doctor_name' => '—', 'schedule' => null, 'quota_total' => 0, 'quota_remaining' => 0, 'type' => 'BPJS'],
            ['clinic_slug' => 'obgyn',   'clinic_name' => 'Obgyn',       'clinic_icon' => 'obgyn',   'clinic_gradient' => 'from-amber-500 to-orange-500', 'doctor_name' => '—', 'schedule' => null, 'quota_total' => 0, 'quota_remaining' => 0, 'type' => 'BPJS'],
            ['clinic_slug' => 'mata',    'clinic_name' => 'Poli Mata',   'clinic_icon' => 'mata',    'clinic_gradient' => 'from-cyan-500 to-teal-500',  'doctor_name' => '—', 'schedule' => null, 'quota_total' => 0, 'quota_remaining' => 0, 'type' => 'BPJS'],

            // Doctors for Internis (sesuai gambar)
            ['clinic_slug' => 'internis','clinic_name' => 'Penyakit Dalam','clinic_icon' => 'internis','clinic_gradient' => 'from-emerald-500 to-cyan-500','doctor_name' => 'dr. Lani, Sp.PD','schedule' => 'Senin–Kamis 08:00–16:00','quota_total' => 30,'quota_remaining' => 20,'type' => 'BPJS'],
            ['clinic_slug' => 'internis','clinic_name' => 'Penyakit Dalam','clinic_icon' => 'internis','clinic_gradient' => 'from-emerald-500 to-cyan-500','doctor_name' => 'dr. Bimo, Sp.PD','schedule' => 'Jumat 09:00–12:00','quota_total' => 20,'quota_remaining' => 0,'type' => 'BPJS'],
        ];

        DB::table('poliklinik_bpjs')->truncate();
        DB::table('poliklinik_bpjs')->insert($rows);
    }
}