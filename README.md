# MPAS — Sistem Pengurusan Aset Tak Alih

**Majlis Daerah Marang, Terengganu**

MPAS ialah sistem aplikasi web dalaman Majlis Daerah Marang (MDM). Sistem ini mengurus rekod aset tak alih Majlis, iaitu bangunan dan tanah, secara berpusat. Ia menyokong kerja pendaftaran aset, pemeriksaan berkala, pemantauan status serta pelaporan kepada pengurusan.

---

## Kandungan

1. [Objektif Sistem](#objektif-sistem)
2. [Fungsi Utama](#fungsi-utama)
3. [Peranan Pengguna](#peranan-pengguna)
4. [Teknologi](#teknologi)
5. [Keperluan Sistem](#keperluan-sistem)
6. [Pemasangan (Persekitaran Pembangunan)](#pemasangan-persekitaran-pembangunan)
7. [Pelaksanaan ke Pelayan Produksi](#pelaksanaan-ke-pelayan-produksi)
8. [Proses Latar Belakang](#proses-latar-belakang)
9. [Keselamatan](#keselamatan)
10. [Pengurusan Repositori](#pengurusan-repositori)
11. [Hak Milik](#hak-milik)

---

## Objektif Sistem

- Mewujudkan satu pangkalan data berpusat bagi semua aset tak alih Majlis.
- Memudahkan pemeriksaan dan penyelenggaraan aset secara teratur dan boleh dijejak.
- Menyediakan maklumat yang tepat dan terkini untuk membantu pengurusan membuat keputusan.
- Mengurangkan kebergantungan kepada rekod manual dan hamparan (*spreadsheet*).

## Fungsi Utama

| Modul | Penerangan |
| :--- | :--- |
| **Daftar Aset** | Pendaftaran dan kemas kini maklumat aset bangunan dan tanah. |
| **Pemeriksaan Aset** | Rekod pemeriksaan bangunan berserta butiran keadaan setiap komponen. |
| **Iklan Aset** | Pengurusan iklan aset untuk disewakan. Iklan yang tamat tempoh ditutup secara automatik setiap hari. |
| **Papan Pemuka & Statistik** | Ringkasan bilangan, status dan keadaan aset. |
| **Tetapan** | Penyelenggaraan data rujukan, komponen bangunan dan kawalan akses pengguna. |
| **Notifikasi Masa Nyata** | Kemas kini dan makluman secara langsung melalui Laravel Reverb. |

## Peranan Pengguna

Capaian setiap peranan ditetapkan melalui menu **Tetapan › Akses Pengguna**. Peranan yang tersedia termasuk:

- **Pentadbir Sistem** — mengurus pengguna, tetapan dan data rujukan.
- **Pengguna Jabatan** — mendaftar, mengemas kini dan memeriksa aset.
- **PGT (Pengurusan Tertinggi)** — melihat papan pemuka, statistik dan laporan.

## Teknologi

| Komponen | Versi / Butiran |
| :--- | :--- |
| Rangka kerja | Laravel 12 |
| Bahasa | PHP 8.2 ke atas (produksi: PHP 8.3-FPM) |
| Pangkalan data | MySQL 8.4 LTS |
| Aset hadapan | Vite, Node.js 24 |
| Pelayan web | Nginx |
| Masa nyata | Laravel Reverb |
| Baris gilir | Laravel Queue (pemacu `database`) |

## Keperluan Sistem

- PHP 8.2 atau lebih tinggi dengan sambungan berikut: `bcmath`, `curl`, `gd`, `intl`, `mbstring`, `pdo_mysql`, `xml` dan `zip`
- Composer 2.x
- Node.js 20 atau lebih tinggi beserta npm
- MySQL 8.x

## Pemasangan (Persekitaran Pembangunan)

```bash
# 1. Klon repositori
git clone https://github.com/mdm-mrg/mpas.git
cd mpas

# 2. Pasang kebergantungan
composer install
npm install

# 3. Sediakan fail persekitaran
cp .env.example .env
php artisan key:generate
```

Kemudian, kemas kini tetapan pangkalan data dalam fail `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mpas
DB_USERNAME=
DB_PASSWORD=
```

Akhir sekali, jalankan migrasi dan mulakan aplikasi:

```bash
php artisan migrate
php artisan storage:link
npm run dev
php artisan serve
```

## Pelaksanaan ke Pelayan Produksi

Langkah kemas kini biasa di pelayan:

```bash
cd /var/www/mpas
php artisan down
git pull
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan up
sudo systemctl restart mpas-queue mpas-reverb
```

> **Penting:** Ambil salinan sandaran pangkalan data sebelum menjalankan `migrate` di pelayan produksi.

## Proses Latar Belakang

| Proses | Kaedah | Fungsi |
| :--- | :--- | :--- |
| Baris gilir | Perkhidmatan systemd `mpas-queue` | Memproses tugasan tak segerak seperti e-mel dan notifikasi. |
| Reverb | Perkhidmatan systemd `mpas-reverb` | Pelayan WebSocket untuk kemas kini masa nyata. |
| Penjadual | Cron setiap minit (`schedule:run`) | Menjalankan tugasan berjadual, contohnya `aset:tamat-iklan` setiap hari jam 00:05. |

## Keselamatan

- Fail `.env`, salinan pangkalan data (`*.sql`) dan kandungan `storage/` **tidak boleh** dimuat naik ke repositori.
- Kata laluan dan kunci aplikasi disimpan dalam pengurus kata laluan, bukan dalam dokumentasi atau kod sumber.
- Pangkalan data hanya boleh dicapai secara setempat (*localhost*) di pelayan.
- Mod nyahpepijat (`APP_DEBUG`) mesti ditetapkan kepada `false` di pelayan produksi.
- Sebarang isu keselamatan hendaklah dilaporkan terus kepada Unit Teknologi Maklumat MDM, dan **bukan** melalui *Issues* awam.

## Pengurusan Repositori

| Repositori | Kegunaan |
| :--- | :--- |
| `mdm-mrg/mpas` | Repositori rasmi Majlis. Pelayan produksi menarik (*pull*) kod daripada repositori ini. |

Semua perubahan diuji dalam persekitaran pembangunan sebelum ditolak ke repositori rasmi.

## Hak Milik

© Majlis Daerah Marang. Hak cipta terpelihara.

Sistem ini dibangunkan secara dalaman untuk kegunaan rasmi Majlis Daerah Marang. Sebarang penggunaan, penyalinan atau pengedaran tanpa kebenaran bertulis Majlis adalah tidak dibenarkan.
