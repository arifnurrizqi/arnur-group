# ERP Contractor · Landing Page Arnur Tech

Buka `index.html` untuk melihat halaman. Untuk hosting statis, unggah `index.html`, `assets/`, dan `sitemap.xml` ke lokasi yang dijelaskan di bawah. File siap pakai menggunakan CSS Tailwind yang sudah dikompilasi, aset lokal, dan JavaScript biasa. Halaman dapat dibuka tanpa Laravel, API, dan koneksi CDN.

## Edit halaman

- Konten, modul, dan tujuan tombol kontak ada di `index.html`. Tautan Request Demo ada di hero dan bagian `id="kontak"`. Keduanya membuka draft WhatsApp untuk menjadwalkan demo.
- `tailwind.css` adalah sumber gaya. Dari root repo, jalankan `npm ci` jika dependensi belum terpasang, lalu `node arnur-tech-erp/build-css.mjs` setelah mengubah kelas Tailwind di HTML atau sumber CSS. Sertakan `assets/site.css` hasil build saat memublikasikan.
- `assets/site.js` menangani navigasi seluler dan rotasi tab pratinjau. Interval diatur pada konstanta `rotationDelay` dalam milidetik.
- Pratinjau memakai data ilustrasi. Foto fasilitas industri dibuat untuk menggambarkan konteks kerja kontraktor. Logo diambil dari aset Arnur Tech dalam repo.

## Publikasi dan pengindeksan

1. Sajikan `index.html`, `assets/`, dan `sitemap.xml` pada **https://tech.arnur.id/erp/**. Arahkan `/erp` dan `/erp/index.html` ke `/erp/` jika hosting mengekspos URL tersebut secara terpisah.
2. Pastikan halaman mengembalikan HTTP 200 dan bisa dibuka anonim. Periksa bahwa `robots.txt` di root **tech.arnur.id** serta header HTTP tidak menghalangi pengindeksan halaman. Jika mengelola file root tersebut, tambahkan `Sitemap: https://tech.arnur.id/erp/sitemap.xml` ke aturan yang ada.
3. Setelah URL aktif, verifikasi domain di [Google Search Console](https://search.google.com/search-console/), kirim **https://tech.arnur.id/erp/sitemap.xml**, lalu gunakan Inspeksi URL untuk meminta pengindeksan halaman. [Panduan sitemap Google](https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap)

Alamat canonical, metadata berbagi, dan data terstruktur di `index.html` memakai URL publik di atas. Pratinjau berbagi memakai `assets/erp-contractor-share.jpg`.
