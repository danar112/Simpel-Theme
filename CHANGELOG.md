# Changelog

Semua perubahan penting pada tema ini dicatat di file ini.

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

## [1.4.0] - 2027-01-01

### Ditambahkan

- Hero section otomatis dari Customizer (judul, deskripsi, tombol).
- Infinite scroll AJAX penuh dengan fetchNextPosts dari WP REST API.
- Top bar yang bisa dikonfigurasi (background, teks, menu).
- Customizer tambahan: typografi, spacing, opsi tombol, header layout.
- Peningkatan aksesibilitas: ARIA labels, focus management, kontras warna.
- Optimasi performa: preload aset, defer JS, gambar lazy load.

### Diperbaiki

- `simpel_copyright_text()`: menggunakan default `footer_copyright` sendiri.
- Logic opsi Customizer: guard null control pada `sanitize_number`.
- Peningkatan fallback tanpa JavaScript pada header navigation.

### Diubah

- Kompatibel dengan WordPress 7.2 dan PHP 8.2+.

## [1.3.0] - 2026-12-18

### Ditambahkan

- Opsi Customizer untuk menampilkan atau menyembunyikan estimasi waktu baca.
- Workflow CI GitHub Actions: PHPCS, PHP lint, dan build aset.
- `CHANGELOG.md`, `.editorconfig`, dan `.nvmrc`.
- Atribut label dinamis pada tombol mode gelap dan menu mobile.
- Prioritas muat (`fetchpriority="high"`) untuk gambar pertama di daftar artikel.

### Diubah

- `simpel_icon()` dipecah menjadi `simpel_get_icon()` dan wrapper cetak.
- Meta postingan dirapikan menjadi satu alur penyusunan item.
- Estimasi waktu baca kini mengabaikan shortcode.
- Menghapus helper, varian tombol, dan utilitas CSS yang tidak terpakai.
- Palet default diselaraskan dengan gaya GeneratePress.

### Diperbaiki

- Meta penulis tidak lagi menampilkan teks kosong jika penulis tidak tersedia.
- Fokus keyboard berpindah ke panel saat menu mobile dibuka dan kembali ke tombol saat ditutup.
- Submenu dapat ditutup dengan tombol Escape.

## [1.0.0] - 2026-12-13

Rilis awal:

- Hybrid classic theme dengan `theme.json` dan Tailwind CSS v4.
- Layout bergaya GeneratePress: header minimal, daftar artikel polos, sidebar 300 px.
- Mode gelap, breadcrumb, JSON-LD, block patterns, widget, dan integrasi dasar WooCommerce.
- Opsi Customizer, editor style, aksesibilitas, dan dukungan terjemahan.
