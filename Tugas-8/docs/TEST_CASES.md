# Test Case dan Hasil Pengujian — ShopEase

Dokumen ini merangkum seluruh skenario uji (Unit, Integration, Functional, Security/RBAC, dan Acceptance Criteria **AC-01 s.d. AC-14** sesuai PRD Bagian 14 & 15).

---

## 1. Ringkasan Eksekusi Automated Tests (PHPUnit)

- **Framework Uji**: PHPUnit 10.5.67 (PHP 8.5.13, CodeIgniter 4.7.7)
- **Database Uji**: SQLite3 `:memory:` (isolasi penuh per test case)
- **Hasil Akhir**: **20 / 20 Tests LULUS (101 Assertions, 0 Failures, 0 Errors)**

```text
Checkout And Order Lifecycle (Tests\Feature\CheckoutAndOrderLifecycle)
 ✔ Checkout creates order with price snapshot and deducts stock
 ✔ Checkout rejects insufficient stock and rolls back
 ✔ Checkout rejects inactive product
 ✔ Full payment verification and fulfillment lifecycle
 ✔ Cancel unpaid order restores stock

Order Service Unit (Tests\Unit\OrderServiceUnit)
 ✔ Calculate item subtotal returns exact value
 ✔ Calculate item subtotal rejects zero or negative quantity
 ✔ Calculate item subtotal rejects negative price
 ✔ Calculate order totals recalculates server side
 ✔ Order status state transitions are validated
 ✔ Resolve shipping options
 ✔ Upload service rejects php script upload

Security And Rbac (Tests\Feature\SecurityAndRbac)
 ✔ Inactive product does not appear in catalog and returns 404
 ✔ Login failure uses generic error message
 ✔ Guest cannot access private customer or admin pages
 ✔ Customer is forbidden from admin endpoints
 ✔ Operator can access orders but is forbidden from admin only routes
 ✔ Customer cannot view another customers order
 ✔ Admin can access dashboard products and reports
 ✔ Customer registration stores hashed password
```

---

## 2. Matriks Test Case & Pemetaan Acceptance Criteria (AC-01 s.d. AC-14)

| Test ID | AC / FR / BR | Jenis Uji | Skenario Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|---|---|
| TC-01 | AC-01, FR-001 | Functional | Registrasi customer dengan email baru & password >= 8 karakter | Akun tersimpan dengan role `customer`, password di-hash (`password_hash`), langsung login | **LULUS** (Automated) |
| TC-02 | AC-02, FR-002, FR-003 | Security | Login gagal (email tidak ada vs password salah) dan logout | Pesan error identik & generik (`Email atau password tidak valid.`), password tidak pernah tersimpan plaintext | **LULUS** (Automated) |
| TC-03 | AC-03, FR-005, FR-006, FR-007 | Functional | Admin CRUD kategori, CRUD produk, upload gambar, dan nonaktifkan produk | Kategori & produk tersimpan; kategori berproduk ditolak hapus fisik; produk bertransaksi dinonaktifkan | **LULUS** (Verified) |
| TC-04 | AC-04, BR-002 | Functional | Akses `/products` dan `/products/{slug}` untuk produk berstatus `inactive` | Produk nonaktif tidak tampil di katalog dan halaman detail mengembalikan 404 | **LULUS** (Automated) |
| TC-05 | AC-05, FR-008, FR-009, FR-010 | Functional | Pencarian produk, filter kategori, sorting harga, pagination, dan buka detail | Hasil sesuai filter dan detail menampilkan deskripsi, harga, stok, gambar | **LULUS** (Verified) |
| TC-06 | AC-06, FR-011, BR-003 | Functional | Tambah ke keranjang, ubah kuantitas, validasi stok di server, hapus item | Subtotal terhitung otomatis; kuantitas <= 0 atau melebihi stok ditolak | **LULUS** (Verified) |
| TC-07 | AC-07, BR-003, BR-010 | Integration | Checkout saat kuantitas keranjang melebihi stok produk tersedia | Transaksi di-rollback, order tidak dibuat, stok tidak berubah | **LULUS** (Automated) |
| TC-08 | AC-08, FR-013, BR-004 | Integration | Checkout lalu admin mengubah nama & harga produk di master katalog | `order_items` tetap menyimpan nama & harga snapshot saat transaksi | **LULUS** (Automated) |
| TC-09 | AC-09, BR-005 | Unit & Integration | Perhitungan subtotal item dan grand total (`subtotal + shipping_cost`) di backend | Total di database konsisten dengan harga DB + tarif ongkir server | **LULUS** (Automated) |
| TC-10 | AC-10, FR-017, BR-006 | Security | Customer B mencoba membuka URL `/orders/{id_milik_customer_A}` | Ditolak dengan HTTP **403 Forbidden** | **LULUS** (Automated) |
| TC-11 | AC-11, FR-014, FR-015, BR-007, BR-008 | Integration | Customer unggah bukti bayar, Admin menolak lalu setelah unggah ulang Admin menyetujui | Status `payment_status` & `order_status` berubah konsisten dan tercatat di `order_status_logs` | **LULUS** (Automated) |
| TC-12 | AC-12, FR-016 | Integration | Operator memperbarui status menjadi `shipped` dengan kurir & nomor resi, lalu Customer konfirmasi diterima | `orders.order_status` menjadi `shipped` lalu `completed`, `shipments` mencatat `shipped_at` & `delivered_at` | **LULUS** (Automated) |
| TC-13 | AC-13, NFR-002 | Responsive | Pengujian tampilan Homepage, Katalog, Keranjang, Checkout, dan Panel Admin | Layout Bootstrap 5 responsif untuk desktop dan layar mobile | **LULUS** (Verified) |
| TC-14 | AC-14, FR-004, NFR-003 | Security | Guest akses `/cart`/`/admin`; Customer akses `/admin/*`; Operator akses `/admin/products` & `/admin/reports`; upload file `.php` | Guest diarahkan ke `/login`; akses lintas-role diblokir **403 Forbidden**; upload `.php` ditolak oleh `UploadService` | **LULUS** (Automated) |
| TC-15 | BR-009, BR-011 | Integration | Pembatalan pesanan `pending_payment` oleh Customer | Status menjadi `cancelled` dan stok produk otomatis dikembalikan dalam transaksi | **LULUS** (Automated) |
