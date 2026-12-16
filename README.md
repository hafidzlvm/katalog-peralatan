# Katalog Peralatan Kantor

Aplikasi katalog peralatan kantor sederhana untuk uji seleksi programmer Laravel.
Dibangun dengan **Laravel 13 + Blade + Tailwind CSS**, database **MySQL 8 di Docker**,
autentikasi session, dan 2 peran: **Admin** (CRUD penuh) dan **Viewer** (hanya lihat).

## Fitur

- Login 2 peran; otorisasi dicek di **backend** (middleware `role:admin` + policy), bukan sekadar menyembunyikan tombol.
- CRUD peralatan: kode unik (wajib), nama wajib, kategori wajib dari seeder, status `aktif`/`nonaktif`.
- Halaman daftar + form tambah/ubah (tanpa halaman detail).
- Validasi backend: kode duplikat ditolak; edit tanpa mengganti kode tetap tersimpan.
- Endpoint REST JSON `GET /api/equipment` → **401 untuk tamu**; halaman daftar memuat data via `fetch()` ke endpoint ini.
- UI responsif (tabel di desktop, kartu di HP) dengan pesan validasi, empty state, error load, dan konfirmasi hapus.

## Prasyarat

- PHP 8.5 + Composer
- Node.js 20+ (untuk build aset)
- Docker + Docker Compose

## Instalasi

```bash
git clone <url-repo-private-anda> katalog-peralatan
cd katalog-peralatan
composer install
npm install
cp .env.example .env
php artisan key:generate
```

## Setup Database (Docker)

Jalankan MySQL 8 lewat Docker Compose (port host **3307**):

```bash
docker compose up -d
```

Konfigurasi DB di `.env` (sudah sesuai `.env.example`):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=katalog
DB_USERNAME=katalog
DB_PASSWORD=katalog123
```

Migrasi + seeder (kategori, 2 akun uji, 6 data contoh):

```bash
php artisan migrate --seed
```

Build aset frontend:

```bash
npm run build
```

Jalankan server:

```bash
php artisan serve        # http://127.0.0.1:8000
```

## Akun Uji

| Peran   | Email          | Password | Hak akses                     |
|---------|----------------|----------|-------------------------------|
| Admin   | `admin@tes.test`  | `password` | CRUD penuh                  |
| Viewer  | `viewer@tes.test` | `password` | Hanya melihat daftar         |

## Cara Coba API

Endpoint: `GET /api/equipment` (JSON, wajib login).

Tamu (tanpa cookie session) → **401**:

```bash
curl -i http://127.0.0.1:8000/api/equipment
# HTTP/1.1 401 Unauthorized
```

Login dulu untuk mendapatkan cookie, lalu panggil API:

```bash
# Ambil CSRF token + cookie
curl -c /tmp/katalog-cookie.txt http://127.0.0.1:8000/login > /tmp/login.html
TOKEN=$(grep -o 'name="_token" value="[^"]*"' /tmp/login.html | head -1 | sed 's/.*value="//;s/"//')

# Login
curl -b /tmp/katalog-cookie.txt -c /tmp/katalog-cookie.txt \
  -X POST http://127.0.0.1:8000/login \
  -d "_token=$TOKEN" \
  -d "email=admin@tes.test" -d "password=password" -i

# Panggil API (cookie hasil login)
curl -b /tmp/katalog-cookie.txt -H "Accept: application/json" \
  http://127.0.0.1:8000/api/equipment
```

Contoh respons 200:

```json
{
  "data": [
    {
      "id": 1,
      "code": "EQ-0001",
      "name": "Kursi Kantor",
      "category_id": 1,
      "category": "Furnitur",
      "status": "aktif",
      "created_at": "2026-12-16 10:00:00",
      "updated_at": "2026-12-16 10:00:00"
    }
  ]
}
```

## Perintah Tes

```bash
php artisan test --compact     # jalankan seluruh tes
vendor/bin/pint --format agent # format kode (PHP)
npm run build                  # build aset
```

3 tes wajib (fitur):

1. `ViewerAccessTest` — viewer ditolak **403** saat create/update/delete via backend; tamu **401** di API.
2. `EquipmentValidationTest::test_duplicate_code_is_rejected_and_not_saved` — kode duplikat ditolak, data tidak tersimpan.
3. `EquipmentValidationTest::test_update_without_changing_code_succeeds` — edit tanpa ganti kode tetap tersimpan.

## Struktur Penting

```
routes/web.php                       # route halaman + endpoint /api/equipment
app/Http/Controllers/EquipmentController.php       # CRUD halaman
app/Http/Controllers/Api/EquipmentController.php   # JSON (401 utk tamu)
app/Http/Requests/                    # validasi backend (unique kode, ignore saat update)
app/Policies/EquipmentPolicy.php       # otorisasi per peran
database/seeders/                     # kategori, akun uji, data contoh
tests/Feature/                        # tes PHPUnit
```

## Catatan

- Tanpa registrasi, lupa password, pencarian, filter, API eksternal, atau modul tambahan — sesuai lingkup uji.
- Berjalan sepenuhnya lokal (tanpa hosting).
