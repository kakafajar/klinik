# Klinik Modern Care Website

Website klinik kesehatan modern dengan desain premium menggunakan PHP dan Tailwind CSS.

## Cara Menjalankan (How to Run)

Karena website ini dibangun menggunakan **PHP** dan **Tailwind CSS (CDN)**, Anda tidak perlu melakukan proses build yang rumit.

### 1. Pastikan Web Server Aktif
Pastikan Anda menggunakan **Laragon**, **XAMPP**, atau web server lain yang mendukung PHP.
- Folder project ini berada di: `C:\laragon\www\klinik`

### 2. Akses Melalui Browser
Buka browser Anda dan kunjungi salah satu URL berikut (tergantung konfigurasi Laragon Anda):

- **Opsi 1 (Auto Virtual Host):** [http://klinik.test](http://klinik.test)
- **Opsi 2 (Localhost):** [http://localhost/klinik](http://localhost/klinik)

## Cara Deploy ke Netlify (Penting!)
Project ini aslinya menggunakan PHP. Untuk deploy ke Netlify (yang hanya mendukung static HTML), lakukan langkah berikut:

1. Saya telah membuatkan folder **`public`** secara otomatis. Folder ini berisi versi statis (`index.html`) dari website.
2. Drag & Drop folder **`public`** tersebut ke dashboard Netlify Anda.
3. Website akan langsung aktif.

**Catatan:** Jika Anda mengubah file PHP, Anda perlu menjalankan ulang script build atau update file HTML secara manual. Untuk saat ini, gunakan folder `public` yang sudah ada.

## Struktur Folder
- `public/`: Folder siap deploy untuk Netlify.
- `index.php`: Source code utama (PHP).
- `includes/`: Berisi file potongan kode (header, footer).
- `assets/`: Berisi gambar dan script tambahan.

## Catatan Teknis
- **Tailwind CSS**: Menggunakan versi CDN, sehingga tidak perlu menjalankan `npm run build`. Anda bisa langsung mengedit file PHP/HTML dan perubahan akan langsung terlihat setelah refresh browser.
- **Icons**: Menggunakan Lucide Icons (via CDN).
- **Font**: Menggunakan Google Fonts (Inter).
