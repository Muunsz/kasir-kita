# Instruksi Lengkap Setup Proyek "KasirKita"

Dokumen ini berisi panduan langkah demi langkah untuk men-setup proyek Laravel "KasirKita" di Windows (PowerShell). Termasuk: instalasi alat, pembuatan project, instalasi package, membuat file/migrasi berurutan, menjalankan migration & seed, setup frontend (Vite + Tailwind + Alpine), dan perintah penting lainnya.

---

## Prasyarat (What to install)
- Windows 10/11
- Git (https://git-scm.com/)
- VS Code (https://code.visualstudio.com/)
- Laragon (direkomendasikan) atau XAMPP (untuk MySQL & PHP) — Laragon memudahkan pengaturan PHP/DB
- PHP >= 8.2 (pastikan path PHP tersedia di PATH atau melalui Laragon)
- Composer v2.x (https://getcomposer.org/)
- Node.js LTS (18.x/20.x) + npm (https://nodejs.org/)
- (Opsional) Docker Desktop jika ingin container

VS Code extensions yang direkomendasikan:
- PHP Intelephense
- Laravel Extra Intellisense or Laravel Blade Snippets
- Blade Formatter
- Tailwind CSS IntelliSense
- ESLint, Prettier
- GitLens

Pastikan extension PHP yang dibutuhkan aktif: `pdo`, `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`.

---

## 1. Buat project Laravel baru
Perintah PowerShell (jalankan di folder yang diinginkan):

```powershell
cd 'D:\Projek Utama'
composer create-project laravel/laravel KasirKita
cd KasirKita
git init
git add .
git commit -m "Initial Laravel scaffold"
```

Jika sudah ada repo (seperti project Anda saat ini), cukup skip create-project.

## 2. Konfigurasi `.env`
Salin file contoh dan generate key:

```powershell
copy .env.example .env
php artisan key:generate
```

Contoh konfigurasi database di `.env` (Laragon default):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kasirkita
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan credensial bila perlu.

---

## 3. Install Composer packages penting
Rekomendasi paket composer (jalankan di root proyek):

```powershell
composer require spatie/laravel-permission barryvdh/laravel-dompdf maatwebsite/excel
composer require --dev laravel/breeze barryvdh/laravel-ide-helper laravel/telescope
```

Publish konfigurasi yang perlu:

```powershell
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

Catatan: sesuaikan paket dengan kebutuhan proyek.

---

## 4. Install Node packages & Tailwind + Alpine

```powershell
npm install
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p
npm install alpinejs
```

Update `resources/css/app.css`:

```css
@tailwind base;
@tailwind components;
@tailwind utilities;
```

Update `resources/js/app.js`:

```js
import './bootstrap';
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();
```

Jalankan dev server Vite:

```powershell
npm run dev
```

---

## 5. Struktur migrasi — per-tabel (urutan pembuatan)
Di bawah ini perintah `php artisan make:migration` yang direkomendasikan untuk membuat satu file migrasi per tabel. Jalankan perintah ini di root proyek (PowerShell). Urutan penting agar foreign key referensi ada saat migrasi dijalankan.

1) Cache
```powershell
php artisan make:migration create_cache_table --create=cache
php artisan make:migration create_cache_locks_table --create=cache_locks
```

2) Jobs / Queue
```powershell
php artisan make:migration create_jobs_table --create=jobs
php artisan make:migration create_job_batches_table --create=job_batches
php artisan make:migration create_failed_jobs_table --create=failed_jobs
```

3) Users
```powershell
php artisan make:migration create_users_table --create=users
```

4) Kategori & Produk
```powershell
php artisan make:migration create_kategoris_table --create=kategoris
php artisan make:migration create_produks_table --create=produks
```

5) Members & Diskons
```powershell
php artisan make:migration create_members_table --create=members
php artisan make:migration create_diskons_table --create=diskons
```

6) Transaksi & Detail
```powershell
php artisan make:migration create_transaksis_table --create=transaksis
php artisan make:migration create_detail_transaksis_table --create=detail_transaksis
```

7) Struk
```powershell
php artisan make:migration create_struks_table --create=struks
```

8) Laporan
```powershell
php artisan make:migration create_laporan_transaksis_table --create=laporan_transaksis
php artisan make:migration create_laporan_stoks_table --create=laporan_stoks
```

9) Sessions
```powershell
php artisan make:migration create_sessions_table --create=sessions
```

Setelah membuat file migrasi, edit setiap file di `database/migrations` dan isi schema sesuai spesifikasi (contoh model yang sudah Anda minta). Contoh potongan (ambil dari intruksi Anda):

```php
// contoh pada create_produks_table.php
Schema::create('produks', function (Blueprint $table) {
    $table->id();
    $table->string('kode_produk')->unique();
    $table->string('nama_produk');
    $table->foreignId('kategori_id')->constrained('kategoris')->onDelete('cascade');
    $table->integer('stok');
    $table->decimal('harga_beli', 10, 2);
    $table->decimal('harga_jual', 10, 2);
    $table->timestamps();
});
```

Untuk `transaksis`, gunakan `dateTime('tanggal_transaksi')` dan field decimal seperti `total_harga`, `total_diskon`, `total_bayar`, `jumlah_uang`, `kembalian`.

---

## 6. Menjalankan migrasi & seeder
Jika Anda yakin migrasi sudah benar dan tidak perlu menyimpan data lama, jalankan (destruktif):

```powershell
# HAPUS SEMUA DATA dan jalankan migrasi baru
php artisan migrate:fresh --seed

# jika hanya migrasi tanpa seed
php artisan migrate:fresh

# atau jika ingin menambah migrasi ke DB yang sudah ada tanpa menghapus data
php artisan migrate
```

Jika Anda menggunakan `spatie/laravel-permission` atau package lain yang perlu `vendor:publish`, jalankan perintah `vendor:publish` sebelum migrate.

---

## 7. Membuat Model, Controller, Resource secara cepat
Contoh perintah membuat model + controller resource:

```powershell
php artisan make:model Produk -mcr
# -m membuat migration, -c controller, -r resource methods
php artisan make:model Member -mcr
php artisan make:model Transaksi -mcr
```

Untuk seeder & factory:

```powershell
php artisan make:factory ProdukFactory --model=Produk
php artisan make:seeder ProdukSeeder
php artisan db:seed --class=ProdukSeeder
```

---

## 8. Build assets untuk produksi

```powershell
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 9. Deployment checklist singkat
Options:
- Set `APP_ENV=production` dan `APP_DEBUG=false` di `.env` production
- Jalankan `composer install --no-dev --optimize-autoloader`
- `npm run build`
- `php artisan migrate --force`
- `php artisan config:cache && php artisan route:cache && php artisan view:cache`
- Setup supervisor / systemd untuk workers jika menggunakan queue

---

## 10. Perintah utilitas & troubleshooting
- Buat storage symlink: `php artisan storage:link`
- Jalankan queue worker lokal: `php artisan queue:work`
- Lihat route list: `php artisan route:list`
- Hapus cache config: `php artisan config:clear`

Jika ada konflik migrasi (foreign key), pastikan urutan migrasi sesuai dan foreign table sudah dibuat terlebih dahulu.

---

## Assets (Aset yang harus ada dan digunakan)
Berikut daftar aset yang direkomendasikan untuk disertakan dalam proyek `KasirKita`, lokasi penyimpanan, format, dan contoh perintah untuk menyalin/menempatkan aset.

- Folder dan lokasi:
    - `public/images/` : logo, favicon, ilustrasi, placeholder image, foto produk sample.
    - `public/icons/` : file SVG/PNG untuk icon custom (jika tidak memakai icon package).
    - `public/fonts/` : font self-host (e.g., Inter, Nunito). Simpan woff2/woff.
    - `resources/views/pdf/` : template Blade untuk PDF (struk, invoice) — file `.blade.php`.
    - `resources/images/` : sumber gambar (master) yang bisa diproses/dioptimasi sebelum di-copy ke `public/`.
    - `public/storage/` : file yang diupload user (setelah `php artisan storage:link`).
    - `database/seeders/assets/` : (opsional) contoh file CSV/JSON/Excel untuk seeder data (produk, member) — untuk load sample data.

- Aset penting (file rekomendasi):
    - `public/favicon.ico` dan `public/apple-touch-icon.png` (atur ukuran: 32x32, 180x180).
    - `public/images/logo.svg` (logo utama, vektor), `public/images/logo.png` (fallback 512x512).
    - `public/images/default-avatar.png` (200x200) untuk user tanpa foto.
    - `public/images/product-placeholder.svg` (atau 800x800 PNG) untuk produk tanpa gambar.
    - `public/images/hero.jpg` / `illustration-*.svg` untuk halaman marketing (opsional).
    - `public/fonts/Inter-Variable.woff2` atau `public/fonts/Nunito-Regular.woff2` untuk performa.

- Format dan ukuran rekomendasi:
    - Logo & ikon: gunakan SVG (vektor) bila memungkinkan. PNG fallback 512x512 atau lebih kecil untuk retina.
    - Foto produk: JPG atau WebP, lebar 1200px (disimpan versi 800px, 400px untuk thumbnail).
    - Font: WOFF2 (prioritaskan), lalu WOFF.
    - PDF templates: gunakan Blade + font yang di-embed atau pastikan DomPDF mendukung font.

- Struktur folder contoh (PowerShell):

```powershell
# buat folder jika belum ada
New-Item -ItemType Directory -Path .\public\images -Force
New-Item -ItemType Directory -Path .\public\fonts -Force
New-Item -ItemType Directory -Path .\resources\views\pdf -Force
New-Item -ItemType Directory -Path .\public\icons -Force
```

- Menyalin aset contoh ke folder proyek (PowerShell):

```powershell
# dari folder tempat aset disimpan (contoh C:\assets) ke project
Copy-Item -Path 'C:\assets\favicon.ico' -Destination '.\public\favicon.ico' -Force
Copy-Item -Path 'C:\assets\logo.svg' -Destination '.\public\images\logo.svg' -Force
Copy-Item -Path 'C:\assets\default-avatar.png' -Destination '.\public\images\default-avatar.png' -Force
Copy-Item -Path 'C:\assets\Inter.woff2' -Destination '.\public\fonts\Inter.woff2' -Force
```

- Integrasi storage dan upload:
    - Jalankan: `php artisan storage:link` agar `storage/app/public` tersedia di `public/storage`.
    - Pastikan upload path di config (mis. `filesystems.php`) diatur ke `public` atau provider (S3) untuk produksi.

- Asset pipelines & optimasi:
    - Gunakan `imageoptim`, `sharp`, atau plugin npm (sharp) untuk mengoptimasi gambar saat build pipeline.
    - Untuk fonts, gunakan subset dan WOFF2 untuk produksi.

- Ikon & library yang direkomendasikan:
    - Heroicons (SVG) — mudah dipakai bersama Tailwind: https://heroicons.com/
    - FontAwesome (jika butuh ikon tambahan) — gunakan versi SVG/JS untuk performa.

- PDF / struk assets:
    - Taruh template struk di `resources/views/pdf/struk.blade.php`.
    - Jika DomPDF tidak mendukung font tertentu, gunakan font web-safe atau register font via DomPDF config.

- Contoh file seed/sample yang berguna:
    - `database/seeders/assets/products.csv` — berisi kode_produk,nama_produk,harga_beli,harga_jual,stok,kategori
    - `database/seeders/assets/members.csv` — berisi nomor_member,nama_member,no_telepon

Catatan: selalu commit aset kecil (logo, icons, fonts) ke repo; file besar seperti foto produk biasanya disimpan di storage/ atau CDN dan tidak di-commit.


## Lampiran: Urutan perintah lengkap (PowerShell)
Salin dan jalankan langkah per langkah (sesuaikan `DB_*` di .env terlebih dahulu):

```powershell
# 1. Clone atau buat project
cd 'D:\Projek Utama'
composer create-project laravel/laravel KasirKita
cd KasirKita
git init

# 2. Environment
copy .env.example .env
php artisan key:generate
# Edit .env untuk DB credentials

# 3. Install composer packages
composer require spatie/laravel-permission barryvdh/laravel-dompdf maatwebsite/excel
composer require --dev laravel/breeze barryvdh/laravel-ide-helper laravel/telescope

php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"

# 4. Install node deps
npm install
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p
npm install alpinejs

# 5. Buat migrations per tabel (urutan penting)
php artisan make:migration create_cache_table --create=cache
php artisan make:migration create_cache_locks_table --create=cache_locks
php artisan make:migration create_jobs_table --create=jobs
php artisan make:migration create_job_batches_table --create=job_batches
php artisan make:migration create_failed_jobs_table --create=failed_jobs
php artisan make:migration create_users_table --create=users
php artisan make:migration create_kategoris_table --create=kategoris
php artisan make:migration create_produks_table --create=produks
php artisan make:migration create_members_table --create=members
php artisan make:migration create_diskons_table --create=diskons
php artisan make:migration create_transaksis_table --create=transaksis
php artisan make:migration create_detail_transaksis_table --create=detail_transaksis
php artisan make:migration create_struks_table --create=struks
php artisan make:migration create_laporan_transaksis_table --create=laporan_transaksis
php artisan make:migration create_laporan_stoks_table --create=laporan_stoks
php artisan make:migration create_sessions_table --create=sessions

# 6. Edit migration files sesuai schema (lihat bagian contoh di atas)
# 7. Jalankan migrasi (destructive):
php artisan migrate:fresh --seed

# 8. Jalankan dev server dan vite
npm run dev
php artisan serve
```

---

Jika Anda mau, saya bisa:
- Membuat `README.md` yang lebih ringkas untuk developer baru.
- Menambahkan contoh `vite.config.js`, `tailwind.config.js`, dan contoh Blade layout.

Beritahu saya jika Anda ingin saya juga menjalankan `php artisan migrate:fresh --seed` di terminal workspace sekarang (ingat: ini akan menghapus data). Jika ya, saya akan menjalankannya setelah Anda konfirmasi.

---

Terima kasih — beri tahu bagian mana yang ingin Anda perjelas atau tambahkan (mis. contoh isi migrasi lengkap tiap file, seeders, atau skrip CI/CD).
