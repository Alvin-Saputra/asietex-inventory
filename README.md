# 🚀 Installation Guide

Ikuti langkah-langkah berikut untuk menjalankan project Laravel di lingkungan lokal.
## 0. Clone this repository:

```bash
git clone [[https://github.com/your-username/booka-room-frontend.git](https://github.com/Alvin-Saputra/asietex-inventory)]
cd asietex-inventory
```
---

## 1. Install PHP Dependencies (Composer)

Buka terminal pada direktori project, kemudian jalankan perintah berikut untuk mengunduh seluruh dependency Laravel.

```bash
composer install
```

---

## 2. Install Frontend Dependencies (NPM)

Install dependency frontend, kemudian build asset menggunakan Vite.

```bash
npm install
npm run build
```

---

## 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

### Menggunakan Terminal

```bash
cp .env.example .env
```

### Atau Secara Manual

Copy atau rename file `.env.example` menjadi `.env`.

Kemudian buka file `.env` dan sesuaikan konfigurasi database Anda.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=asietex_inventory
DB_USERNAME=root
DB_PASSWORD=
```

### Atau:
1. Jika sudah ada file .env pada project, bisa lanjut ke step selanjutnya
2. Bisa juga dengan masukkan file .env yang telah diberikan pada file pengumpulan ke root direktori project.

> **Catatan:** Pastikan database **`asietex_inventory`** sudah dibuat terlebih dahulu di MySQL.

---

## 4. Generate Application Key

Jalankan perintah berikut untuk membuat application key Laravel.

```bash
php artisan key:generate
```

---

## 5. Migrasi Database dan Seeding

Pastikan service MySQL (misalnya melalui XAMPP) sudah berjalan dan database telah dibuat.

Selanjutnya jalankan perintah berikut untuk membuat struktur tabel sekaligus mengisi data awal.

```bash
php artisan migrate --seed
```

Seeder akan membuat data awal aplikasi, termasuk akun pengguna untuk proses login.

---

## 6. Menjalankan Aplikasi

Jalankan development server Laravel menggunakan perintah berikut.

```bash
php artisan serve
```

Aplikasi dapat diakses melalui browser pada alamat berikut:

```
http://localhost:8000
```

---

# 🔐 Default Login

Gunakan akun berikut untuk mencoba aplikasi setelah proses seeding selesai.

| Email | Password |
|--------|----------|
| `admin@example.com` | `password123` |

> **Catatan:** Sesuaikan kredensial di atas apabila Anda menggunakan data seeder yang berbeda.

---

# ✅ Instalasi Selesai

Apabila seluruh langkah di atas berhasil dijalankan tanpa error, maka aplikasi siap digunakan.

Selamat mencoba! 🎉
