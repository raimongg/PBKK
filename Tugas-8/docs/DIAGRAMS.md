# Dokumentasi Perancangan Sistem — ShopEase

Dokumen ini memuat rancangan **Use Case Diagram**, **Activity Diagram**, **State Diagram**, dan **Entity Relationship Diagram (ERD)** untuk aplikasi **ShopEase** (Deliverables #2 dan #3 PRD).

---

## 1. Use Case Diagram

```mermaid
flowchart LR
    Guest([Pengunjung / Guest])
    Customer([Customer])
    Operator([Operator Toko])
    Admin([Administrator])

    subgraph ShopEase["Sistem Toko Online ShopEase"]
        UC1["Lihat Homepage & Katalog"]
        UC2["Cari, Filter & Detail Produk"]
        UC3["Registrasi & Login"]
        UC4["Kelola Keranjang Belanja"]
        UC5["Kelola Alamat & Checkout"]
        UC6["Unggah Bukti Pembayaran"]
        UC7["Lihat Riwayat & Lacak Pesanan"]
        UC8["Konfirmasi Pesanan Diterima"]
        UC9["Kelola Kategori & Produk + Upload Gambar"]
        UC10["Verifikasi / Tolak Bukti Pembayaran"]
        UC11["Perbarui Pemrosesan & Input Kurir/Resi"]
        UC12["Lihat Dashboard & Laporan Penjualan"]
        UC13["Kelola Pengguna"]
    end

    Guest --> UC1
    Guest --> UC2
    Guest --> UC3

    Customer --> UC1
    Customer --> UC2
    Customer --> UC3
    Customer --> UC4
    Customer --> UC5
    Customer --> UC6
    Customer --> UC7
    Customer --> UC8

    Operator --> UC3
    Operator --> UC11

    Admin --> UC3
    Admin --> UC9
    Admin --> UC10
    Admin --> UC11
    Admin --> UC12
    Admin --> UC13
```

---

## 2. Activity Diagram — Alur Belanja, Pembayaran, dan Pemenuhan Pesanan

```mermaid
flowchart TD
    Start([Mulai]) --> Browse["Customer menjelajahi katalog & membuka detail produk"]
    Browse --> CheckLogin{"Sudah login sebagai Customer?"}
    CheckLogin -- Tidak --> Auth["Login / Registrasi Customer"]
    Auth --> AddCart
    CheckLogin -- Ya --> AddCart["Tambah produk ke keranjang (validasi stok & status aktif di server)"]
    AddCart --> Checkout["Pilih alamat pengiriman & layanan ongkir (Hemat/Reguler/Ekspres)"]
    Checkout --> ServerCheck{"DB Transaction: Stok cukup & produk aktif?"}
    ServerCheck -- Tidak --> Rollback["Rollback transaksi & tampilkan pesan error ke Customer"]
    Rollback --> AddCart
    ServerCheck -- Ya --> CreateOrder["Buat Order, Snapshot Order Items, Payment (unpaid), Shipment (pending), Kurangi Stok & Kosongkan Cart"]
    CreateOrder --> UploadProof["Customer transfer manual & unggah bukti pembayaran"]
    UploadProof --> AdminReview{"Admin memeriksa bukti pembayaran"}
    AdminReview -- Ditolak --> Rejected["Payment = rejected, Order = pending_payment (Customer unggah ulang)"]
    Rejected --> UploadProof
    AdminReview -- Disetujui --> Verified["Payment = verified, Order = processing"]
    Verified --> PackShip["Operator/Admin menyiapkan barang, input kurir & nomor resi -> Order = shipped"]
    PackShip --> CustomerConfirm["Customer menerima paket & konfirmasi selesai -> Order = completed, Shipment = delivered"]
    CustomerConfirm --> End([Selesai])
```

---

## 3. State Machine Diagram (Status Pesanan & Pembayaran Terpisah — BR-008)

### 3.1 Transisi `order_status`
```mermaid
stateDiagram-v2
    [*] --> pending_payment : Checkout berhasil
    pending_payment --> waiting_verification : Customer unggah bukti bayar
    pending_payment --> cancelled : Dibatalkan (stok dikembalikan)
    waiting_verification --> processing : Admin menyetujui pembayaran
    waiting_verification --> pending_payment : Admin menolak bukti bayar
    waiting_verification --> cancelled : Admin membatalkan (stok dikembalikan)
    processing --> shipped : Operator/Admin input kurir & resi
    processing --> cancelled : Admin membatalkan (stok dikembalikan)
    shipped --> completed : Customer/Admin konfirmasi selesai
    completed --> [*]
    cancelled --> [*]
```

### 3.2 Transisi `payment_status`
```mermaid
stateDiagram-v2
    [*] --> unpaid : Pesanan dibuat
    unpaid --> submitted : Customer unggah bukti transfer
    submitted --> verified : Admin menyetujui bukti
    submitted --> rejected : Admin menolak bukti
    rejected --> submitted : Customer unggah ulang bukti
    verified --> [*]
```

---

## 4. Entity Relationship Diagram (ERD — `db_shopease`)

```mermaid
erDiagram
    users ||--o{ addresses : "memiliki"
    users ||--o| carts : "memiliki"
    users ||--o{ orders : "membuat"
    users ||--o{ payments : "memverifikasi (verified_by)"
    users ||--o{ shipments : "memperbarui (updated_by)"
    users ||--o{ order_status_logs : "mengubah (changed_by)"

    categories ||--o{ products : "mengelompokkan"

    carts ||--o{ cart_items : "berisi"
    products ||--o{ cart_items : "dimasukkan ke"

    addresses ||--o{ orders : "tujuan pengiriman"
    orders ||--|{ order_items : "memiliki rincian"
    products ||--o{ order_items : "direferensikan"
    orders ||--|| payments : "memiliki pembayaran"
    orders ||--|| shipments : "memiliki pengiriman"
    orders ||--o{ order_status_logs : "mencatat riwayat status"

    users {
        int id PK
        varchar name
        varchar email UK
        varchar password_hash
        varchar role
        varchar phone
        tinyint is_active
        datetime created_at
        datetime updated_at
    }

    categories {
        int id PK
        varchar name
        varchar slug UK
        text description
        tinyint is_active
        datetime created_at
        datetime updated_at
    }

    products {
        int id PK
        int category_id FK
        varchar name
        varchar slug UK
        text description
        decimal price
        int stock
        varchar image
        varchar status
        datetime created_at
        datetime updated_at
    }

    carts {
        int id PK
        int user_id FK
        datetime created_at
        datetime updated_at
    }

    cart_items {
        int id PK
        int cart_id FK
        int product_id FK
        int quantity
        datetime created_at
        datetime updated_at
    }

    addresses {
        int id PK
        int user_id FK
        varchar recipient_name
        varchar phone
        text address
        varchar city
        varchar province
        varchar postal_code
        tinyint is_default
        datetime created_at
        datetime updated_at
    }

    orders {
        int id PK
        int user_id FK
        int address_id FK
        varchar order_number UK
        datetime order_date
        varchar shipping_service
        decimal subtotal
        decimal shipping_cost
        decimal total
        varchar order_status
        text notes
        datetime created_at
        datetime updated_at
    }

    order_items {
        int id PK
        int order_id FK
        int product_id FK
        varchar product_name
        decimal price
        int quantity
        decimal subtotal
    }

    payments {
        int id PK
        int order_id FK
        varchar method
        decimal amount
        varchar proof_file
        varchar payment_status
        text rejection_reason
        int verified_by FK
        datetime verified_at
        datetime created_at
        datetime updated_at
    }

    shipments {
        int id PK
        int order_id FK
        varchar courier
        varchar tracking_number
        varchar shipment_status
        datetime shipped_at
        datetime delivered_at
        int updated_by FK
        datetime created_at
        datetime updated_at
    }

    order_status_logs {
        int id PK
        int order_id FK
        varchar entity_type
        varchar from_status
        varchar to_status
        int changed_by FK
        text note
        datetime created_at
    }
```
