# Antrum — Instalasi dan Penggunaan

## Prasyarat
- PHP 8.2+ (disarankan 8.4), Composer terbaru
- Node.js 18+ (untuk Vite), NPM
- Git (opsional, jika clone dari repo)
- SQLite (default project sudah menyiapkan `database/database.sqlite`)

## Langkah Instalasi (Windows)

1) Instal dependensi PHP (Composer)
```bash
composer install
```

2) Duplikasi file environment
```bash
copy .env.example .env
```

3) Set konfigurasi `.env`
- Pastikan nilai berikut:
  - `APP_ENV=local`
  - `APP_DEBUG=true`
  - `APP_URL=http://127.0.0.1:8000`
  - `DB_CONNECTION=sqlite`
  - `DB_DATABASE=` biarkan kosong untuk pakai default `database/database.sqlite` (sesuai `config/database.php`)

4) Buat file SQLite jika belum ada
```bash
type NUL > database\database.sqlite
```

5) Generate app key
```bash
php artisan key:generate
```

6) Migrasi database (jalankan bila skema belum ada)
```bash
php artisan migrate
```

7) Instal dependensi front-end
```bash
npm install
```

8) Build asset (production) atau jalankan dev server Vite
```bash
npm run build
```

9) Jalankan server Laravel
```bash
php artisan serve
```

Akses aplikasi: `http://127.0.0.1:8000`

## Rute Utama
- Beranda: `GET /beranda`
- Display (default komponen Livewire): `GET /display`
- Display dengan 2 segmen plasma:
  - `GET /display/{plasmaA}/{plasmaB}`
  - Format segmen: `start-end` (misal `1-3`) atau angka tunggal (misal `2`)
  - Contoh: `http://127.0.0.1:8000/display/1-3/4-6`
- Display dengan 1 segmen (variasi lain di proyek):
  - `GET /display/{plasmaFilter}`
  - Contoh: `http://127.0.0.1:8000/display/1-6`

## Perilaku Halaman Display
- Menampilkan Plasma A dan Plasma B:
  - Plasma A: rentang pertama (misal 1–3)
  - Plasma B: rentang kedua (misal 4–6)
- Setiap kartu loket:
  - Header: menampilkan `loket_id` (diambil dari tiket terbaru pada tabel `queues`)
  - Konten: menampilkan tiket terbaru dengan status `called` atau `recalled`
- Sinkronisasi otomatis dengan `wire:poll.2s` (Livewire)

## Menggunakan Route Closure (Opsional)
Jika Anda memakai route closure:
```php
Route::get('/display/{plasmaA}/{plasmaB}', function ($plasmaA, $plasmaB) {
    return view('display', ['plasmaA' => $plasmaA, 'plasmaB' => $plasmaB]);
})->name('display.plasma');
```
Buat wrapper view `resources/views/display.blade.php` yang memanggil komponen Livewire `Display`:

```html:d%3A%5C__Programmer%5C__%20Kerja%5CPT.%20Ummi%20Bogor%5Cantrum%5Cresources%5Cviews%5Cdisplay.blade.php
<x-layouts.app>
    <livewire:display :plasma-a="$plasmaA" :plasma-b="$plasmaB" />
</x-layouts.app>
```

Alternatifnya, arahkan route langsung ke komponen Livewire tanpa wrapper:
```php
Route::get('/display/{plasmaA}/{plasmaB}', \App\Livewire\Display::class)->name('display.plasma');
```

## Troubleshooting
- “View [display] not found”:
  - Penyebab: Memanggil `view('display')` tetapi file `resources/views/display.blade.php` belum dibuat.
  - Solusi: Buat wrapper view seperti di atas atau ubah route langsung ke komponen Livewire.
- Perubahan route/view tidak ter-update:
```bash
php artisan route:clear
```
```bash
php artisan view:clear
```
```bash
php artisan optimize:clear
```
- Data tiket tidak tampil:
  - Pastikan aksi panggil/ulang menyimpan `queues.loket_id` dengan `lokets.id` dan status `called` atau `recalled`.

## Catatan
- Proyek siap ORM (Eloquent). Beberapa query `Display` menggunakan Query Builder untuk efisiensi; dapat di-refactor ke Eloquent bila diperlukan.
- Untuk deployment, gunakan `npm run build` dan `APP_ENV=production` dengan `APP_DEBUG=false`.
