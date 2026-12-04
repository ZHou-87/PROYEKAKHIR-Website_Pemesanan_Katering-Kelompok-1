# PROYEKAKHIR-Website_Pemesanan_Katering-Kelompok-1
PROYEK AKHIR KELOMPOK 1 DENGAN TEMA WEBSITE PEMESANAN KATERING
# KateringKu — Website Pemesanan Katering Nusantara

**KateringKu** adalah aplikasi web pemesanan katering berbasis **Laravel** yang dirancang untuk memudahkan pelanggan memesan paket Tumpeng, Nasi Kotak, dan Minuman secara online dengan perhitungan ongkos kirim transparan, jadwal pemesanan minimal **H-3**, pembayaran digital (**QRIS** & **Transfer Bank**), serta manajemen operasional terpisah untuk **Admin** dan **Owner**.

---

## Link Hosting

- **Production (Vercel):
https://proyekakhir-website-pemesanan-katering-kelompok-1-mswgnkeoe.vercel.app/

---

## Teknologi yang Digunakan

- **Backend:** PHP `^8.4`, Laravel `^13.17`
- **Autentikasi & Hak Akses:** Laravel Breeze, Laravel Sanctum `^4.0`, Spatie Laravel Permission `^8.5` (RBAC: `owner`, `admin`, `customer`)
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js, Bootstrap Icons
- **Database & Storage:** PostgreSQL / Supabase, S3-compatible Storage (`league/flysystem-aws-s3-v3`)
- **Deployment:** Vercel (`vercel-php@0.8.0`)

---

## Fitur Utama

- **Beranda Terpadu (Guest & Customer):** Etalase menu aktif dengan filter kategori (*Semua*, *Makanan*, *Minuman*), *Quick Preview* modal, serta ringkasan pesanan aktif khusus Customer yang login.
- **Katalog Menu Publik:** Pencarian awal kata (*word-prefix search*), filter kategori, pengurutan harga/nama/minimal order, dan tombol pesan cepat.
- **Pemesanan Multi-Menu & Aturan H-3:**
  - Tanggal acara minimal **3 hari dari tanggal pemesanan (H-3)**.
  - Validasi minimal porsi per menu dan pencegahan pemilihan menu ganda.
  - Metode **Delivery** (ongkir gratis untuk jarak **1–2 km**, jarak **3 km** = **Rp 7.000** + **Rp 2.000/km** berikutnya, maksimal **40 km**) dan **Pickup** (ambil di dapur, tanpa input alamat & ongkir **Rp 0**).
- **Pembayaran Digital & Auto-Expire 10 Menit:** Mendukung **QRIS**, **Transfer BCA**, **Mandiri**, dan **BRI** lengkap dengan hitung mundur 10 menit dan cetak struk (`window.print()`).
- **Panel Admin:** Dashboard ringkasan, kelola menu (CRUD + upload gambar + sakelar aktif/nonaktif), daftar customer (*read-only*), serta validasi pesanan 1-klik (`Diproses` / `Selesai` / `Batalkan` dengan alasan pembatalan wajib).
- **Panel Owner:** Dashboard ringkasan bisnis & omzet, manajemen user & role, serta laporan pemasukan transaksi selesai lengkap dengan filter tanggal dan cetak laporan.
- **REST API v1 (`/api/v1`):** Autentikasi Sanctum, katalog menu, pemesanan customer, dan validasi pesanan admin.

---

## Petunjuk Instalasi (Lokal)

### Prasyarat
- PHP `>= 8.4`
- Composer
- Node.js & npm
- Database (PostgreSQL)

### Langkah Instalasi

1. **Clone repository dan masuk ke folder proyek:**
   ```bash
   git clone <url-repository-anda>
   cd kateringku
   ```

2. **Install dependensi PHP & JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Salin file environment dan buat application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database pada file `.env`:**
   Sesuaikan `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` (serta konfigurasi `AWS_*` / S3 jika menggunakan penyimpanan gambar eksternal).

5. **Jalankan migrasi dan seeder database:**
   ```bash
   php artisan migrate --seed
   ```
   *(Seeder akan menjalankan `RoleSeeder`, `UserSeeder`, dan `MenuSeeder`.)*

6. **Build aset frontend dan jalankan server lokal:**
   ```bash
   npm run build
   php artisan serve
   ```
   Buka aplikasi di browser melalui `http://127.0.0.1:8000`.

---

## Alur Penggunaan

### 1. Guest (Pengunjung)
1. Membuka halaman utama (`/`) untuk melihat informasi layanan, transparansi ongkir, dan etalase menu pilihan.
2. Membuka `/catalog` untuk mencari atau menyaring menu berdasarkan kategori dan harga.
3. Mendaftar akun melalui `/register` (otomatis mendapatkan role `customer`) atau masuk melalui `/login`.

### 2. Customer (Pelanggan)
1. Setelah login, customer diarahkan ke Beranda (`/`) dan dapat melihat ringkasan pesanan aktif.
2. Memilih menu dari Beranda atau Katalog, lalu klik **Pesan** untuk masuk ke halaman buat pesanan (`/customer/orders/create`).
3. Menambahkan satu atau lebih menu (sesuai minimal porsi masing-masing), memilih tanggal acara minimal **H-3**, memilih metode **Delivery** (isi jarak & alamat) atau **Pickup**, serta memilih metode pembayaran (**QRIS** / **Transfer Bank**).
4. Menyelesaikan konfirmasi pembayaran di halaman `/customer/orders/{order}/pay` dalam batas waktu **10 menit** (status berubah dari `pending` menjadi `waiting_validation`).
5. Memantau status pesanan di `/customer/orders` dan mencetak struk di halaman detail pesanan (`/customer/orders/{order}`).

### 3. Admin
1. Login akan diarahkan ke `/admin/dashboard`.
2. Mengelola daftar menu di `/menus` (tambah, ubah, aktif/nonaktifkan menu di katalog publik, atau hapus menu).
3. Memvalidasi pesanan masuk di `/admin/orders`: mengubah status menjadi **Diproses** (`processed`), **Selesai** (`completed`), atau **Batalkan** (`cancelled` dengan mengisi alasan pembatalan minimal 5 karakter).
4. Melihat daftar pelanggan terdaftar (*read-only*) di `/admin/customers`.

### 4. Owner
1. Login akan diarahkan ke `/owner/dashboard` untuk memantau total omzet, pesanan selesai, total menu, dan total pelanggan.
2. Mengelola akun & role pengguna (`owner`, `admin`, `customer`) di `/owner/users`.
3. Melihat dan mencetak laporan pemasukan transaksi selesai berdasarkan rentang tanggal di `/owner/reports`.
