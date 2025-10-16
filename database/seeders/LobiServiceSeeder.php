<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LobiServiceSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $items = [
            [
                'code' => 'igd',
                'name' => 'IGD',
                'description' => 'Pelayanan gawat darurat prioritas pasien kritis.',
                'hours' => '24 jam',
                'location' => 'IGD - Gedung Utama',
                'categories' => json_encode(['Umum','BPJS','Asuransi/Perusahaan']),
                'icon' => 'igd',
                'gradient' => 'from-rose-500 to-fuchsia-500',
                'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'cs',
                'name' => 'Customer Service',
                'description' => 'Informasi, registrasi, dan bantuan layanan pasien.',
                'hours' => '07:00–20:00',
                'location' => 'Lobi Utama',
                'categories' => json_encode(['Umum','BPJS','Asuransi/Perusahaan']),
                'icon' => 'cs',
                'gradient' => 'from-cyan-500 to-teal-500',
                'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'kasir',
                'name' => 'Kasir',
                'description' => 'Pembayaran dan verifikasi tagihan layanan.',
                'hours' => '07:00–20:00',
                'location' => 'Lobi Utama',
                'categories' => json_encode(['Umum','BPJS','Asuransi/Perusahaan']),
                'icon' => 'kasir',
                'gradient' => 'from-violet-500 to-fuchsia-500',
                'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'ri',
                'name' => 'Rawat Inap',
                'description' => 'Administrasi pendaftaran dan perawatan inap.',
                'hours' => '08:00–17:00',
                'location' => 'Lantai 2 - Adm RI',
                'categories' => json_encode(['Umum','Asuransi/Perusahaan']),
                'icon' => 'ri',
                'gradient' => 'from-emerald-500 to-cyan-500',
                'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'rj',
                'name' => 'Rawat Jalan',
                'description' => 'Pendaftaran dan administrasi poliklinik.',
                'hours' => '07:00–16:00',
                'location' => 'Poliklinik - Gedung B',
                'categories' => json_encode(['Umum','Asuransi/Perusahaan']), // tanpa BPJS
                'icon' => 'rj',
                'gradient' => 'from-amber-500 to-orange-500',
                'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'doc',
                'name' => 'Dokumen Administrasi Pasien',
                'description' => 'Surat keterangan, legal dokumen, dan rekam medis.',
                'hours' => '08:00–16:00',
                'location' => 'Lobi - Adm Dokumen',
                'categories' => json_encode(['Umum','Asuransi/Perusahaan']),
                'icon' => 'doc',
                'gradient' => 'from-sky-500 to-indigo-500',
                'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            // tambahan agar sinkron dengan display loket
            [
                'code' => 'farmasi',
                'name' => 'Farmasi',
                'description' => 'Pengambilan dan penyerahan obat.',
                'hours' => '07:00–20:00',
                'location' => 'Depo Farmasi',
                'categories' => json_encode(['Umum','BPJS','Asuransi/Perusahaan']),
                'icon' => 'farmasi',
                'gradient' => 'from-cyan-500 to-teal-500',
                'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'lab',
                'name' => 'Laboratorium',
                'description' => 'Pemeriksaan laboratorium klinik.',
                'hours' => '07:00–16:00',
                'location' => 'Laboratorium',
                'categories' => json_encode(['Umum','BPJS','Asuransi/Perusahaan']),
                'icon' => 'lab',
                'gradient' => 'from-sky-500 to-indigo-500',
                'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'rad',
                'name' => 'Radiologi',
                'description' => 'Layanan radiologi dan imaging.',
                'hours' => '07:00–16:00',
                'location' => 'Radiologi',
                'categories' => json_encode(['Umum','BPJS','Asuransi/Perusahaan']),
                'icon' => 'rad',
                'gradient' => 'from-violet-500 to-fuchsia-500',
                'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
        ];

        DB::table('services')->upsert(
            $items,
            ['code'],
            ['name','description','hours','location','categories','icon','gradient','is_active','updated_at']
        );
    }
}