# Simpel

Tema WordPress ringan, cepat, dan mudah dimodifikasi. Dibangun sebagai **hybrid classic theme** dengan `theme.json`, Tailwind CSS v4, dan JavaScript vanilla tanpa jQuery.

- **Versi:** 1.4.1
- **Text domain:** `simpel`
- **Kebutuhan:** WordPress 6.7+, PHP 8.1+
- **Lisensi:** GPL-2.0-or-later

## Fitur

- Layout responsif dengan sidebar opsional (kanan, kiri, atau tanpa sidebar)
- Daftar artikel bergaya GeneratePress: tanpa kartu, gambar penuh, meta ringkas
- Estimasi waktu baca di postingan (bisa dimatikan dari Customizer)
- Mode gelap dengan tombol toggle dan preferensi tersimpan
- Breadcrumb aksesibel + JSON-LD (WebSite, BreadcrumbList, Article/WebPage)
- Block patterns siap pakai (hero, CTA, kartu fitur, testimoni, grid artikel)
- Widget area: 1 sidebar + 4 kolom footer
- Opsi Customizer: warna, lebar kontainer, sudut melengkung, meta postingan, footer
- Dukungan dasar WooCommerce (styling + wrapper, tanpa override template)
- Tanpa request eksternal: font system stack dan ikon SVG inline
- Translation-ready dan siap untuk Theme Check

## Instalasi

### Dari file ZIP

1. Unduh atau buat ZIP folder tema (pastikan folder utama bernama `simpel`).
2. Buka **Tampilan → Tema → Tambah Tema Baru → Unggah Tema**.
3. Pilih file ZIP, klik **Instal Sekarang**, lalu **Aktifkan**.

> Folder `assets/dist/` sudah berisi hasil build, jadi tema langsung bisa dipakai tanpa menjalankan build.

### Manual

Salin folder tema ke `wp-content/themes/simpel`, lalu aktifkan dari menu **Tampilan → Tema**.

## Struktur Folder

```
simpel/
├── style.css                  Header tema (CSS hasil build dimuat terpisah)
├── theme.json                 Token desain untuk editor blok
├── functions.php              Bootstrap, hanya memuat file di inc/
├── inc/
│   ├── setup.php              Theme support, menu, ukuran gambar, optimasi
│   ├── enqueue.php            Loader manifest Vite + skrip mode gelap
│   ├── template-tags.php      Helper: ikon, meta, breadcrumb, paginasi
│   ├── customizer.php         Opsi tema + CSS variabel
│   ├── schema.php             JSON-LD
│   ├── widgets.php            Registrasi sidebar & footer
│   ├── patterns.php           Kategori block pattern
│   └── woocommerce.php        Integrasi WooCommerce (dimuat bila aktif)
├── templates/                 Template halaman: full-width, landing
├── template-parts/            Bagian template (header, footer, konten, komponen)
├── patterns/                  Pola blok PHP
├── src/
│   ├── css/main.css           Sumber Tailwind + komponen
│   ├── css/editor.css         Style editor
│   └── js/                    main.js, dark-mode.js, navigation.js, back-to-top.js
├── assets/dist/               Hasil build Vite (manifest, CSS, JS)
└── languages/simpel.pot       Template terjemahan
```

## Kustomisasi Tanpa Kode

Semua opsi ada di **Tampilan → Sesuaikan (Customizer)**:

| Bagian | Opsi |
| --- | --- |
| Warna & Identitas | Warna aksen, warna latar/teks/garis mode terang dan gelap |
| Tata Letak | Lebar kontainer, sudut melengkung, posisi sidebar, header sticky, breadcrumb, tombol ke atas |
| Blog & Arsip | Gaya daftar (list/grid), tampil tanggal, penulis, kategori, gambar unggulan, estimasi waktu baca |
| Mode Gelap | Aktif/nonaktif, mode awal (auto/terang/gelap) |
| Footer | Jumlah kolom widget, teks footer (`{year}` dan `{site}` otomatis diganti) |

Menu: **Tampilan → Menu** (lokasi *Menu Utama* dan *Menu Footer*).
Widget: **Tampilan → Widget** (Sidebar Utama, Footer 1–4).

### Block patterns

Di editor, klik **+ → Pola → Simpel** untuk menyisipkan hero, CTA, kartu fitur, testimoni, atau grid artikel.

## Kustomisasi dengan Kode

### Mengubah warna dasar Tailwind

Warna & token ada di blok `@theme` pada `src/css/main.css`. Warna runtime mengambil variabel `--simpel-*` yang diisi Customizer, sehingga perubahan di Customizer tetap menang.

### Menambah komponen CSS

Tambahkan aturan di `@layer components` pada `src/css/main.css`, misalnya:

```css
@layer components {
	.callout {
		@apply rounded-xl border border-line bg-surface p-5;
	}
}
```

Lalu jalankan build ulang.

### Hook yang tersedia

- `simpel_option_defaults` — ubah nilai default opsi tema.
- `simpel_breadcrumb_items` — ubah item breadcrumb.
- `simpel_content_width` — ubah lebar konten.
- `simpel_schema_disabled` — paksa matikan JSON-LD (otomatis mati bila Yoast/Rank Math/SEOPress/AIOSEO aktif).

### Menambah template halaman

Buat file di `templates/` dan tambahkan header:

```php
<?php
/**
 * Template Name: Nama Template Saya
 * Template Post Type: page
 */
```

Template akan muncul di pemilih template halaman.

## Development

Prasyarat: Node.js 20.11+ dan PHP 8.1+.

```bash
npm ci               # pasang dependensi sesuai lockfile
npm run dev          # Vite dev server (HMR)
npm run build        # build produksi ke assets/dist/
composer install     # alat lint PHP
composer lint        # PHPCS WordPress Coding Standards
```

Setiap push ke `main` dan pull request menjalankan CI GitHub Actions (PHPCS + build aset) melalui `.github/workflows/ci.yml`. Riwayat perubahan ada di `CHANGELOG.md`.

### Mode pengembangan Vite

Tambahkan ke `wp-config.php`:

```php
define( 'SIMPEL_VITE_DEV', true );
```

Saat `SIMPEL_VITE_DEV` aktif, tema memuat aset dari `http://localhost:5173`. Jalankan `npm run dev` terlebih dahulu. Untuk produksi, hapus baris tersebut dan jalankan `npm run build`.

### WordPress lokal

`npx wp-env start` (membutuhkan Docker). Konfigurasi ada di `.wp-env.json` dan memetakan folder tema ini sebagai `wp-content/themes/simpel`.

## Aksesibilitas & Performa

- Skip link, fokus terlihat, atribut ARIA pada menu dan toggle.
- Mendukung `prefers-reduced-motion` dan `prefers-color-scheme`.
- Aset dimuat kondisional; skrip komentar hanya di halaman singular.
- CSS produksi ±7,6 KB gzip, JS ±1,05 KB gzip.
- Emoji script WordPress dimatikan, gambar memakai `loading="lazy"` dan `decoding="async"`.

## Catatan pembaruan

Slug `simpel` juga dipakai oleh tema lain di wordpress.org. Tema ini menonaktifkan pembaruan otomatis dan menyembunyikan notifikasi pembaruan untuk slug tersebut agar tidak tertimpa. Jika tema akan didistribusikan secara publik, gunakan slug unik (misalnya `simpel-theme`) dan sesuaikan `Text Domain` beserta seluruh pemanggilan terjemahan.

## Lisensi

Dirilis di bawah GNU General Public License v2 atau lebih baru.
