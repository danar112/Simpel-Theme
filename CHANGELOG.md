# Changelog

Semua perubahan penting pada tema ini dicatat di file ini.

## [1.4.1] - 2027-01-01

### Diperbaiki

- `footer_copyright` control ditambahkan di Customizer agar pengguna dapat mengedit teks copyright.
- `show_copyright` opsi Customizer ditambahkan untuk toggle tampilan copyright di footer.
- `enable_infinite_scroll` opsi Customizer ditambahkan untuk aktifkan/menonaktifkan infinite scroll.
- Kelas `infinite-scroll-enabled` ditambahkan ke body saat infinite scroll diaktifkan.
- Data atribut `data-rest-base` dan `data-posts-per-page` ditambahkan ke tag `<body>` untuk akses REST API dari JavaScript.
- `simpel_copyright_text()` menggunakan default `footer_copyright` (kosong) sebagai nilai default.
- `simpel_body_classes()` diperbarui untuk menambahkan class `infinite-scroll-enabled` pada halaman arsip, home, dan search.

## [1.4.0] - 2026-12-18

### Ditambahkan

- Hero section otomatis dari Customizer (judul, deskripsi, tombol).
- Infinite scroll AJAX penuh dengan fetchNextPosts dari WP REST API.
- Top bar yang bisa dikonfigurasi (background, teks, menu).
- Customizer tambahan: typografi, spacing, opsi tombol, header layout.
- Peningkatan aksesibilitas: ARIA labels, focus management, kontras warna.
- Optimasi performa: preload aset, defer JS, gambar lazy load.

### Diperbaiki

- `simpel_copyright_text()`: menggunakan default `footer_copyright` sendiri.

### Diubah

- Kompatibel dengan WordPress 7.2 dan PHP 8.2+.

## [1.3.0] - 2026-12-18

### Ditambahkan

- Hero section untuk halaman beranda dengan gambar, judul, deskripsi, dan tombol.
- Infinite scroll option untuk daftar postingan.
- Top bar / secondary navigation di atas header.
- 4 block pattern baru: pricing table, team grid, testimonial carousel, image-text.
- Search toggle option di header.

### Diperbaiki

- `simpel_sanitize_number()`: guard null control object (Customizer).
- `simpel_reading_time()`: handle post ID 0 di luar loop.
- `simpel_post_meta()`: author ID retrieval yang benar.

### Diubah

- Versi minimum WordPress 6.7+.

## [1.2.0] - 2026-12-18

### Ditambahkan

- Form pencarian di header desktop (header actions).
- Estimasi waktu baca tampil di tampilan arsip/daftar (bukan hanya single post).
- Opsi Customizer `show_copyright` untuk mengontrol tampilan copyright di footer.
- Fungsi `simpel_copyright_text()` dengan placeholder `{year}` dan `{site}`.

### Diperbaiki

- `simpel_sanitize_number()`: guard null control object (Customizer).
- `simpel_reading_time()`: handle post ID 0 di luar loop.
- `simpel_post_meta()`: author ID retrieval yang benar.

### Diubah

- Versi minimum WordPress 6.7+.

## [1.1.1] - 2026-12-13

### Diperbaiki

- JSON-LD di-escape dengan aman untuk konteks `<script>`.
- Schema tidak lagi dicetak untuk konten yang dilindungi password.
- Guard pembaruan tema memakai slug tema aktif dan mendukung objek maupun array.
- Panel navigasi mobile dapat di-scroll dan tetap dapat diakses tanpa JavaScript.
- Kotak navigasi postingan tidak lagi tampil kosong bila tidak ada postingan sebelumnya/berikutnya.
- Paginasi halaman (`wp_link_pages`) ikut memakai gaya pagination yang benar.
- Kata/URL panjang dan tabel lebar tidak lagi memicu scroll horizontal.
- Tahun pada teks footer mengikuti zona waktu situs.
- Breadcrumb untuk post type tanpa arsip tidak lagi membuat tautan kosong.

### Diubah

- Dinyatakan kompatibel hingga WordPress 7.2.

## [1.1.0] - 2026-12-13

### Ditambahkan

- Opsi Customizer untuk menampilkan atau menyembunyikan estimasi waktu baca.
- Workflow CI GitHub Actions: PHPCS, PHP lint, dan build aset.
- `CHANGELOG.md`, `.editorconfig`, dan `.nvmrc`.
- Atribut label dinamis pada tomb