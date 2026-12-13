# Arnur Group CMS

Platform multi-company Arnur Group berbasis Laravel 12 dan Filament 5. Satu aplikasi melayani website Group dan empat unit usaha berdasarkan hostname, dengan satu panel CMS yang membatasi data berdasarkan perusahaan.

## Domain

| Host production | Site |
| --- | --- |
| `arnur.id` | Arnur Group |
| `tech.arnur.id` | Arnur Tech |
| `3d.arnur.id` | Arnur 3D Print |
| `sugar.arnur.id` | Arnur Sugar |
| `store.arnur.id` | Arnur Store |
| `admin.arnur.id` | Panel CMS (target deployment) |

Untuk lokal, resolver juga mengenali `arnur-group.test` dan subdomain dengan pola yang sama.
Jika Windows belum memiliki entri subdomain pada file `hosts`, gunakan alamat bawaan localhost seperti `http://tech.localhost:8080/erp`.

## Stack

- PHP 8.4
- Laravel 12
- Filament 5
- MySQL 8
- Blade dan CSS/JavaScript website Arnur yang sudah ada

## Setup lokal dengan Laragon

Pastikan document root virtual host mengarah ke folder `public`, bukan root repository.

```powershell
$php = 'D:\laragon\bin\php\php-8.4.20-Win32-vs17-x64\php.exe'
& $php artisan migrate --seed
& $php artisan arnur:create-admin admin@example.com
```

Kemudian buka `http://arnur-group.test/admin`. Setelah login, pengguna memilih perusahaan yang akan dikelola.

## Website dinamis dan modul CMS

Halaman publik tidak lagi memakai file HTML statis. Hostname menentukan perusahaan aktif, lalu konten diambil dari database. Setiap website memiliki beranda, halaman umum, artikel, project, katalog produk, formulir inquiry, sitemap, dan robots.txt sendiri.

### Landing page produk

Produk tertentu dapat memiliki landing page mandiri. Contoh pertama adalah ERP Contractor di `https://tech.arnur.id/erp`. Project dan Product memiliki field `landing_path`; ketika diisi `/erp`, kartu konten akan langsung menuju landing page tersebut.

Landing page yang tersedia didaftarkan di `config/product-landings.php`. Untuk produk berikutnya, tambahkan slug, perusahaan pemilik, dan lokasi file landing page ke konfigurasi tersebut, lalu isi `landing_path` pada Project atau Product melalui CMS.

- Companies dan identitas/tema site
- Pages
- Categories
- Posts/blog
- Projects/portfolio
- Products/catalog
- Inquiries/leads
- User-to-company roles

Seeder demo mengisi setiap perusahaan dengan:

- 2 halaman (`home` dan `about`)
- 3 kategori untuk artikel, project, dan produk
- 1 artikel, 1 project, dan 1 produk yang sudah terbit
- 1 inquiry contoh untuk latihan pengelolaan lead

Untuk mengulang database beserta seluruh data contoh:

```powershell
& $php artisan migrate:fresh --seed
```

Perintah tersebut menghapus data database lokal yang sudah ada. Gunakan `migrate --seed` bila tidak ingin mereset data.

Role pada pivot `company_user`: `super_admin`, `company_admin`, `editor`, `sales`, `author`, dan `viewer`. Filament membatasi resource tenant berdasarkan relasi `company_id`; akses ke model `Company` hanya tersedia bagi super admin.

## Pengujian

Test memakai database MySQL terpisah bernama `arnur_group_test`.

```powershell
$php = 'D:\laragon\bin\php\php-8.4.20-Win32-vs17-x64\php.exe'
& $php artisan test
```

## Deployment dengan Docker dan Cloudflare Tunnel

Panduan utama untuk server ini: [deploy/README.md](deploy/README.md).
Stack Docker menjalankan PHP 8.4, Nginx, MySQL 8.4, dan queue worker,
dengan origin tunnel di `127.0.0.1:8080`.

## Alternatif deployment langsung tanpa Docker

1. Arahkan DNS `arnur.id` dan wildcard `*.arnur.id` ke server yang sama.
2. Gunakan SSL untuk apex domain dan wildcard subdomain.
3. Arahkan Nginx/Apache document root ke `public/`.
4. Salin `.env.example` menjadi `.env` dan isi kredensial production.
5. Jalankan `composer install --no-dev --optimize-autoloader`.
6. Jalankan `php artisan migrate --force` dan `php artisan storage:link`.
7. Jalankan `php artisan optimize` setelah konfigurasi final.

Jangan commit `.env`, password, atau kredensial production.
