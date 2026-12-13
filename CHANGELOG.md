# Changelog

Semua perubahan penting pada tema ini dicatat di file ini.

## [1.1.0] - 2026-12-13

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
