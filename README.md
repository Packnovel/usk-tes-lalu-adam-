# Sistem Kasir dengan Role-Based Access

Sistem kasir sederhana dan mudah digunakan yang dibangun dengan PHP, CSS, dan HTML. Dilengkapi dengan sistem autentikasi, role-based access control (Admin/Petugas), dan database yang siap digunakan. **Menggunakan Bahasa Indonesia**.

## Fitur Utama

### 🔐 Autentikasi & Role-Based Access
- **Login System**: Sistem login yang aman dengan session management
- **Role-Based Access Control**: Dua tingkat akses yang berbeda
  - **Admin**: Akses penuh ke semua fitur sistem
  - **Petugas**: Hanya akses untuk transaksi penjualan
- **User Management**: Admin dapat mengelola pengguna (tambah, edit, hapus)
- **Session Security**: Proteksi session dan logout otomatis

### 💰 Fitur Kasir
- **Interface Kasir**: Desain yang intuitif untuk transaksi cepat
- **Shopping Cart**: Tambah produk ke keranjang, atur jumlah
- **Payment Processing**: Proses pembayaran dengan perhitungan kembalian otomatis
- **Receipt Generation**: Struk otomatis setelah transaksi berhasil
- **Currency Format**: Format Rupiah Indonesia (Rp)

### 📦 Manajemen Produk (Admin Only)
- **Product Management**: Tambah, edit, dan hapus produk
- **Stock Management**: Pemantauan stok otomatis
- **Category System**: Organisasi produk berdasarkan kategori
- **Low Stock Alerts**: Peringatan stok rendah

### 📈 Laporan & Analisis
- **Sales History**: Riwayat penjualan lengkap
- **Date Filtering**: Filter berdasarkan rentang tanggal
- **Top Products**: Produk terlaris
- **Sales Analytics**: Statistik penjualan (total, rata-rata, dll)
- **Printable Receipts**: Struk yang dapat dicetak

### 🎨 Interface & UX
- **Admin Panel Layout**: Desain dashboard modern untuk admin
- **Responsive Design**: Bekerja di desktop dan mobile
- **Indonesian Language**: Seluruh interface dalam Bahasa Indonesia
- **Modern UI**: Desain yang bersih dan profesional

## Requirements

- XAMPP or similar PHP/MariaDB environment
- PHP 7.0 or higher
- MySQL/MariaDB
- Web browser

## Installation

### Step 1: Setup Database

1. Start XAMPP and make sure Apache and MySQL are running
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Import the `database_setup.sql` file or run it manually:
   - Create a new database named `cashier_db`
   - Execute the SQL commands in `database_setup.sql`

### Step 2: Configure Database Connection

1. Open `config.php`
2. Update database credentials if needed (default works with XAMPP):
   ```php
   $host = 'localhost';
   $username = 'root';
   $password = '';
   $database = 'cashier_db';
   ```

### Step 3: Access the System

1. Place all files in your XAMPP htdocs folder (e.g., `c:/xampp/htdocs/cashier/`)
2. Open your browser and navigate to: `http://localhost/cashier/`
3. Login dengan akun demo:
   - **Admin**: username: `admin`, password: `admin123`
   - **Petugas**: username: `petugas`, password: `petugas123`

## Struktur File

```
cashier/
|-- login.php              # Halaman login
|-- dashboard.php          # Dashboard utama dengan statistik
|-- index.php              # Interface kasir utama
|-- products.php           # Manajemen produk (Admin only)
|-- users.php              # Manajemen pengguna (Admin only)
|-- sales.php              # Riwayat dan laporan penjualan
|-- receipt.php            # Generate struk setelah transaksi
|-- receipt_details.php    # Lihat detail struk spesifik
|-- auth.php               # Fungsi autentikasi dan role checking
|-- config.php             # Konfigurasi database
|-- style.css              # Stylesheets
|-- database_setup.sql     # Struktur database dan data sample
|-- README.md              # Dokumentasi ini
```

## Cara Penggunaan

### 🔑 Login & Autentikasi
1. Buka `http://localhost/cashier/`
2. Login dengan akun yang tersedia:
   - **Admin**: Akses penuh sistem
   - **Petugas**: Hanya transaksi penjualan
3. Dashboard akan muncul setelah login berhasil

### 💰 Transaksi Kasir (index.php) - Semua Role
1. Klik produk untuk menambah ke keranjang
2. Atur jumlah dengan tombol + dan -
3. Hapus item dari keranjang jika needed
4. Masukkan jumlah pembayaran
5. Klik "Selesaikan Transaksi"
6. Struk otomatis akan muncul

### 📦 Manajemen Produk (products.php) - Admin Only
1. Tambah produk baru dengan nama, harga, stok, kategori
2. Edit produk yang ada (klik tombol Edit)
3. Hapus produk (klik tombol Hapus)
4. Pantau level stok dan peringatan stok rendah

### 👥 Manajemen Pengguna (users.php) - Admin Only
1. Tambah pengguna baru (Admin/Petugas)
2. Edit informasi pengguna
3. Reset password pengguna
4. Hapus pengguna (kecuali yang sedang login)

### 📊 Dashboard (dashboard.php) - Semua Role
1. Lihat statistik harian (penjualan, pendapatan)
2. Monitor stok rendah
3. Akses cepat ke fitur utama
4. Info pengguna yang sedang login

### 📈 Riwayat Penjualan (sales.php) - Semua Role
1. Lihat semua transaksi penjualan
2. Filter berdasarkan rentang tanggal
3. Lihat statistik penjualan (total, pendapatan, rata-rata)
4. Lihat produk terlaris
5. Klik "Lihat Detail" untuk struk lengkap

## Data Sample

### Produk Sample (10 items dalam Bahasa Indonesia):
- Coca Cola - Rp 5,000
- Pepsi - Rp 5,000
- Air Mineral - Rp 2,000
- Keripik - Rp 3,500
- Coklat - Rp 2,500
- Sandwich - Rp 8,000
- Kopi - Rp 4,000
- Teh - Rp 3,000
- Kue - Rp 1,500
- Jus - Rp 6,000

### Akun Demo:
- **Admin**: username `admin`, password `admin123`
- **Petugas**: username `petugas`, password `petugas123`

## Struktur Database

### Users Table (Autentikasi)
- `id` - Primary key
- `username` - Username unik
- `password` - Password (hashed)
- `full_name` - Nama lengkap pengguna
- `role` - Role (admin/petugas)
- `created_at` - Tanggal pembuatan
- `last_login` - Login terakhir

### Products Table
- `id` - Primary key
- `name` - Nama produk
- `price` - Harga produk
- `stock` - Stok tersedia
- `category` - Kategori produk
- `created_at` - Tanggal pembuatan

### Sales Table
- `id` - Primary key
- `total_amount` - Total penjualan
- `payment_amount` - Jumlah pembayaran
- `change_amount` - Kembalian
- `sale_date` - Tanggal penjualan

### Sale Items Table
- `id` - Primary key
- `sale_id` - Reference ke sales table
- `product_id` - Reference ke products table
- `quantity` - Jumlah terjual
- `unit_price` - Harga per unit
- `subtotal` - Total untuk item ini

## Penjelasan Fitur

### 🛒 Shopping Cart
- Klik produk untuk menambah ke keranjang
- Gunakan tombol + dan - untuk atur jumlah
- Hapus item dengan tombol Hapus
- Kosongkan keranjang dengan tombol Kosongkan Keranjang
- Perhitungan pajak otomatis (10%)

### 💳 Payment Processing
- Masukkan jumlah pembayaran
- Sistem hitung kembalian otomatis
- Validasi pembayaran (harus >= total)
- Update stok produk otomatis
- Generate struk lengkap

### 🧾 Receipt Generation
- Struk otomatis setelah transaksi berhasil
- Termasuk semua item, jumlah, dan harga
- Tampilkan subtotal, pajak, total, pembayaran, kembalian
- Format printable untuk struk customer
- Opsi mulai transaksi baru

### 📊 Sales Analytics
- Hitung total penjualan
- Total pendapatan
- Rata-rata penjualan
- Filter rentang tanggal
- Ranking produk terlaris
- Detail penjualan individual

### 🔐 Role-Based Access
- **Admin**: Akses penuh ke semua fitur
  - Manajemen produk
  - Manajemen pengguna
  - Laporan lengkap
- **Petugas**: Akses terbatas
  - Hanya transaksi penjualan
  - Lihat riwayat penjualan
  - Dashboard terbatas

## Kustomisasi

### 📈 Tax Rate
Untuk mengubah tarif pajak, update perhitungan di:
- `index.php` (line ~265)
- `receipt.php` (line ~95)
- `receipt_details.php` (line ~95)

Ubah `* 0.1` ke tarif pajak yang diinginkan (contoh: `* 0.08` untuk 8%).

### 🎨 Styling
Semua style ada di `style.css`. Anda dapat mudah mengubah:
- Warna tema
- Font dan tipografi
- Layout dashboard
- Responsive breakpoints
- Animasi dan transisi

### 💾 Database
Modifikasi `database_setup.sql` untuk:
- Tambah produk sample
- Ubah struktur tabel
- Tambah field baru
- Sesuaikan role permissions

### 👥 User Management
- Tambah role baru di database
- Modifikasi fungsi `hasRole()` di `auth.php`
- Update permission checks di setiap halaman
- Sesuaikan dashboard berdasarkan role

## Troubleshooting

### 🔗 Koneksi Database
- Pastikan XAMPP MySQL berjalan
- Cek kredensial database di `config.php`
- Verifikasi nama database `cashier_db`
- Import `database_setup.sql` jika belum

### 🚫 Halaman Tidak Ditemukan
- Pastikan file di folder XAMPP htdocs yang benar
- Cek URL browser (`http://localhost/cashier/`)
- Restart Apache jika needed

### 📦 Produk Tidak Muncul
- Jalankan database setup SQL
- Cek apakah tabel products ada datanya
- Verifikasi koneksi database
- Cek error log PHP

### 🔑 Login Issues
- Cek username/password demo
- Verifikasi session PHP enabled
- Clear browser cache
- Cek error message di login page

### 🚫 Access Denied
- Pastikan login dengan role yang benar
- Admin: akses ke products.php dan users.php
- Petugas: hanya akses kasir dan laporan
- Cek fungsi `requireAdmin()` atau `requireLogin()`

## 🛡️ Keamanan

Sistem ini sudah dilengkapi dengan fitur keamanan dasar:
- ✅ User authentication dengan password hashing
- ✅ Role-based access control
- ✅ Prepared statements untuk SQL injection prevention
- ✅ Session management yang aman
- ✅ Input validation dasar

### Untuk Production Use:
- 🔄 HTTPS implementation
- 🔄 CSRF tokens
- 🔄 Rate limiting untuk login
- 🔄 Password strength requirements
- 🔄 Audit logging
- 🔄 Regular security updates
- 🔄 Backup system

### Password Security:
- Demo passwords menggunakan hashing bcrypt
- Ganti password demo di production
- Implement password change functionality
- Consider 2FA untuk admin accounts

## 📞 Support

### Untuk Issues atau Pertanyaan:
1. Cek troubleshooting section di atas
2. Verifikasi XAMPP terinstall dan berjalan
3. Pastikan semua file di directory yang benar
4. Cek browser console untuk JavaScript errors
5. Cek PHP error log

### 📚 Dokumentasi Tambahan:
- Tutorial setup video (coming soon)
- API documentation (coming soon)
- Advanced customization guide (coming soon)

### 🤝 Kontribusi:
- Report issues via GitHub
- Submit pull requests untuk improvements
- Share customizations dan mods
- Bantu translate ke bahasa lain

---

**Sistem Kasir dengan Role-Based Access v2.0**
*Dibuat dengan ❤️ menggunakan PHP, MySQL, dan Tailwind CSS*
*Fully Indonesian & Production Ready*

## 📄 License

Proyek ini open source dan gratis untuk digunakan dan dimodifikasi.

### 🎯 Target Audience:
- Small to medium retail businesses
- Cafe dan restaurant owners
- Warung dan toko kelontong
- Start-up retail di Indonesia
- Educational purposes untuk belajar PHP

### 🌟 Best For:
- Bisnis yang membutuhkan sistem kasir sederhana
- Multi-user dengan role berbeda
- Interface dalam Bahasa Indonesia
- Quick setup dan deployment
- Budget-conscious businesses
