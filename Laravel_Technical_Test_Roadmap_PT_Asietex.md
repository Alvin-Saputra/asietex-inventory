# Laravel Technical Test Roadmap - PT Asietex Sinar Indopratama

## Tujuan

Membangun aplikasi **Inventory Barang** dengan: - Login - Master Data
(CRUD) - Transaksi (CRUD) - Relasi database

## Struktur Database

### users

Laravel default.

### categories

-   id
-   name
-   description

### suppliers

-   id
-   name
-   phone
-   address

### products

-   id
-   category_id
-   supplier_id
-   name
-   stock
-   price

### stock_ins

-   id
-   product_id
-   quantity
-   date
-   note

### stock_outs

-   id
-   product_id
-   quantity
-   date
-   note

## Relasi

-   Category hasMany Products
-   Supplier hasMany Products
-   Product belongsTo Category
-   Product belongsTo Supplier
-   Product hasMany StockIns
-   Product hasMany StockOuts

## Roadmap

### Tahap 1

-   Install Laravel
-   Konfigurasi `.env`
-   Buat database
-   Install Breeze
-   Test login

### Tahap 2

-   Migration seluruh tabel
-   Jalankan migrate
-   Tambahkan foreign key

### Tahap 3

-   Buat Model beserta relasi Eloquent

### Tahap 4

-   CRUD Category
-   CRUD Supplier
-   CRUD Product

### Tahap 5

-   CRUD Barang Masuk
-   CRUD Barang Keluar

### Tahap 6

-   Dashboard
    -   Total Barang
    -   Total Supplier
    -   Total Barang Masuk
    -   Total Barang Keluar

### Tahap 7

-   Validasi Form
-   Pagination
-   Search
-   SweetAlert (opsional)

## Struktur Folder

``` text
app/
 ├── Models
 ├── Http/
 │    └── Controllers
resources/
 └── views/
      ├── layouts
      ├── dashboard
      ├── categories
      ├── suppliers
      ├── products
      ├── stock-ins
      └── stock-outs
routes/
 └── web.php
```

## Checklist

-   [ ] Login
-   [ ] Dashboard
-   [ ] CRUD Category
-   [ ] CRUD Supplier
-   [ ] CRUD Product
-   [ ] CRUD Barang Masuk
-   [ ] CRUD Barang Keluar
-   [ ] Relasi Database
-   [ ] Validasi
-   [ ] README instalasi
-   [ ] Project berhasil dijalankan

## Tips

-   Gunakan Resource Controller.
-   Gunakan Route Resource.
-   Gunakan Form Request bila sempat.
-   Commit Git secara berkala.
-   Utamakan aplikasi stabil dibanding fitur berlebihan.
