# 📦 Inventory & Warehouse Manager

**Sistem Manajemen Gudang & Inventaris Berbasis Web** — Platform digital untuk otomatisasi pencatatan, pelacakan, dan pengelolaan inventaris barang secara real-time.

| | |
|---|---|
| **Framework** | Laravel 13 (PHP 8.3+) |
| **Arsitektur** | Model-View-Controller (MVC) + Object-Oriented Programming |
| **Database** | SQLite (development) / MySQL / PostgreSQL (production-ready) |
| **UI** | Bootstrap 5.3 + Bootstrap Icons (CDN) |
| **Lisensi** | MIT |

---

## 📑 Daftar Isi

1. [Tentang Aplikasi](#-tentang-aplikasi)
2. [Tujuan & Manfaat Sistem](#-tujuan--manfaat-sistem)
3. [Fitur Lengkap](#-fitur-lengkap)
4. [Arsitektur Sistem](#-arsitektur-sistem)
5. [Arsitektur OOP](#-arsitektur-oop)
   - [1. Inheritance (Pewarisan)](#1-inheritance-pewarisan)
   - [2. Encapsulation (Enkapsulasi)](#2-encapsulation-enkapsulasi)
   - [3. Polymorphism (Polimorfisme)](#3-polymorphism-polimorfisme)
   - [4. Class Diagram (UML)](#4-class-diagram-uml)
6. [Algoritma & Logika Bisnis](#-algoritma--logika-bisnis)
   - [6.1 Algoritma Stock-In](#61-algoritma-stock-in-barang-masuk)
   - [6.2 Algoritma Stock-Out](#62-algoritma-stock-out-barang-keluar)
   - [6.3 Algoritma SKU Auto-Generate](#63-algoritma-sku-auto-generate)
   - [6.4 Algoritma Low-Stock Detection](#64-algoritma-low-stock-detection)
   - [6.5 Algoritma Expiry Evaluation (Perishable)](#65-algoritma-expiry-evaluation-perishable)
   - [6.6 Algoritma Condition Evaluation (Durable)](#66-algoritma-condition-evaluation-durable)
   - [6.7 Algoritma Reference Number Generation](#67-algoritma-reference-number-generation)
7. [Sequence Diagram (UML)](#-sequence-diagram-uml)
8. [State Machine Diagram](#-state-machine-diagram)
9. [Struktur Database (ERD)](#-struktur-database-erd)
10. [Tech Stack](#-tech-stack)
11. [Instalasi & Menjalankan](#-instalasi--menjalankan)
12. [Struktur Direktori](#-struktur-direktori)
13. [Panduan Penggunaan](#-panduan-penggunaan)
14. [Akun Demo](#-akun-demo)
15. [Keamanan](#-keamanan)
16. [Lisensi](#-lisensi)

---

## 🎯 Tentang Aplikasi

**Inventory & Warehouse Manager** adalah platform sistem manajemen gudang berbasis web modern yang dikembangkan menggunakan **Framework Laravel** (PHP) dengan arsitektur *Model-View-Controller* (MVC) secara penuh. Aplikasi ini dirancang untuk mengotomatisasi pencatatan inventaris barang secara terintegrasi dan akurat, serta meminimalkan *human error* melalui validasi ketat berbasis OOP.

### Masalah yang Diselesaikan

| Masalah | Solusi |
|---------|--------|
| Pencatatan manual rawan kesalahan | Digitalisasi seluruh transaksi dengan validasi otomatis |
| Stok tidak terpantau real-time | Dashboard menampilkan status stok terkini + notifikasi low-stock |
| Kehilangan jejak transaksi | Setiap stock-in/out tercatat dengan nomor referensi unik |
| Barang kedaluwarsa tidak terdeteksi | Evaluasi otomatis kondisi barang berdasarkan tipe |
| Data supplier tidak terstruktur | Database supplier lengkap dengan informasi kontak |
| Stok minus akibat kelalaian | Enkapsulasi mencegah transaksi melebihi stok tersedia |

---

## 🎯 Tujuan & Manfaat Sistem

### Tujuan Utama
1. **Otomatisasi Pencatatan** — Menggantikan pencatatan manual dengan sistem digital yang akurat
2. **Pelacakan Real-Time** — Memfasilitasi pemantauan tingkat stok barang lewat kode unik SKU
3. **Manajemen Supplier** — Mengelola basis data pemasok lengkap dengan informasi kontak
4. **Audit Trail** — Merekam setiap riwayat transaksi masuk (*stock-in*) dan keluar (*stock-out*)
5. **Minimalisasi Human Error** — Validasi otomatis mencegah stok minus dan transaksi tidak valid
6. **Low-Stock Alerts** — Notifikasi otomatis ketika stok menyentuh batas ambang minimum (*threshold*)

### Manfaat Operasional
- **Efisiensi Gudang** — Proses pemesanan ulang (*reorder*) dapat segera dilakukan saat stok rendah
- **Pengambilan Keputusan** — Dashboard menyediakan data real-time untuk keputusan manajemen
- **Kepatuhan** — Barang kedaluwarsa langsung terdeteksi dan dicegah untuk dikeluarkan
- **Transparansi** — Seluruh riwayat transaksi tercatat digital dengan timestamp

---

## 🔧 Fitur Lengkap

### 1. Dashboard (`/dashboard`)
- **6 Kartu Statistik**: Total Barang, Total Qty, Nilai Inventaris, Total Supplier, Stok Masuk Bulan Ini, Stok Keluar Bulan Ini
- **Peringatan Stok Rendah** — Banner alert oranye bila ada barang di bawah threshold
- **Peringatan Kedaluwarsa** — Banner alert merah bila ada barang expired/hampir expired
- **Tabel Low-Stock Items** — Daftar interaktif dengan aksi langsung (Stock In, Detail)
- **Distribusi Tipe Barang** — Pie chart conic-gradient (Perishable vs Durable)
- **Recent Transactions** — 8 transaksi terbaru dengan badge IN/OUT

### 2. Manajemen Barang (`/items`)
- **CRUD Lengkap** — Create, Read, Update, Delete dengan validasi server-side
- **SKU Auto-Generate** — Format: `PRS000001` (perishable) / `DRB000001` (durable)
- **Filter Multi-Dimensi** — Berdasarkan tipe (`perishable`/`durable`), status stok (`low`/`out`/`ok`), pencarian nama/SKU
- **Pagination** — 15 item per halaman dengan query string preservation
- **Quick Actions** — Tombol Stock In, Stock Out, Detail, Edit, Delete di setiap row

### 3. Stock In / Out (`/items/{id}/stock-in`, `/items/{id}/stock-out`)
- **Stock In (Masuk)** — Menambah stok dengan validasi `quantity > 0`
- **Stock Out (Keluar)** — Mengurangi stok dengan validasi bertingkat:
  - ✅ Validasi kuantitas > 0
  - ✅ Validasi stok mencukupi (tidak boleh minus)
  - ✅ Validasi barang tidak kedaluwarsa (khusus perishable)
- **Nomor Referensi Otomatis** — Format: `IN-20250620-0001` / `OUT-20250620-0001`
- **Database Transaction** — Operasi atomic: update stok + catat transaksi dalam satu commit

### 4. Manajemen Supplier (`/suppliers`)
- **CRUD Lengkap** — Nama, kontak person, email, telepon, alamat
- **Relasi Items** — Setiap supplier menampilkan jumlah barang yang disupply
- **Detail Supplier** — Menampilkan daftar semua barang dari supplier tersebut

### 5. Riwayat Transaksi (`/transactions`)
- **Log Lengkap** — Semua transaksi dengan informasi item, user, kuantitas, dan timestamp
- **Filter** — Berdasarkan tipe (`in`/`out`), item, dan rentang tanggal
- **Statistik** — Total kuantitas & jumlah transaksi masuk/keluar
- **Pagination** — 20 item per halaman

### 6. Autentikasi
- **Register** — Pendaftaran akun dengan validasi password minimum
- **Login** — Login dengan email + password + fitur "Ingat saya"
- **Logout** — Session invalidation + CSRF token regeneration
- **Route Protection** — Seluruh rute inventaris diproteksi middleware `auth`

---

## 🏗 Arsitektur Sistem

```
┌─────────────────────────────────────────────────────────┐
│                       BROWSER                           │
│  Bootstrap 5.3 UI + Bootstrap Icons                     │
└────────────────────┬────────────────────────────────────┘
                     │ HTTP Request (GET/POST/PUT/DELETE)
                     ▼
┌─────────────────────────────────────────────────────────┐
│                    LARAVEL ROUTER                        │
│  routes/web.php                                          │
│  ├── GET  /            → welcome (public)                │
│  ├── GET  /login       → AuthController@showLoginForm    │
│  ├── POST /login       → AuthController@login            │
│  ├── GET  /register    → AuthController@showRegisterForm │
│  ├── POST /register    → AuthController@register         │
│  ├── POST /logout      → AuthController@logout           │
│  ├── [auth] /dashboard → DashboardController@index       │
│  ├── [auth] /items/*   → InventoryController            │
│  ├── [auth] /suppliers → SupplierController              │
│  └── [auth] /transactions → StockTransactionController    │
└────────────────────┬────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────┐
│                    MIDDLEWARE                             │
│  web, auth, guest                                        │
│  - StartSession, CSRF, ShareErrors                       │
│  - Authentication guard check                            │
│  - Guest redirect for unauthenticated routes             │
└────────────────────┬────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────┐
│                   CONTROLLERS                             │
│  DashboardController  — Aggregates stats + alerts        │
│  InventoryController  — CRUD + stock-in/out + resolve    │
│  SupplierController   — CRUD supplier                    │
│  StockTransactionController — Transaction log + filter   │
│  AuthController       — Login/register/logout            │
└────────────────────┬────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────┐
│                 MODEL LAYER (OOP)                         │
│                                                          │
│  InventoryItem (Parent)                                  │
│  ├── PerishableItem (Child) — Expiry logic               │
│  ├── DurableItem (Child)    — Age/warranty logic         │
│  ├── StockTransaction       — Transaction records        │
│  ├── Supplier               — Supplier data              │
│  └── User                   — Authentication             │
│                                                          │
│  OOP Pillars:                                            │
│  - Inheritance: PerishableItem/DurableItem extend        │
│                 InventoryItem                            │
│  - Encapsulation: addStock()/removeStock() protect data  │
│  - Polymorphism: getConditionStatus() overridden per type│
└────────────────────┬────────────────────────────────────┘
                     │ Eloquent ORM
                     ▼
┌─────────────────────────────────────────────────────────┐
│                    DATABASE                               │
│  SQLite / MySQL / PostgreSQL                             │
│  Tables: users, items, suppliers, stock_transactions,    │
│          cache, jobs, sessions                           │
└─────────────────────────────────────────────────────────┘
```

---

## 🧬 Arsitektur OOP

Sistem ini mengimplementasikan **tiga pilar utama Pemrograman Berorientasi Objek** secara penuh. Berikut penjelasan mendetail:

### 1. Inheritance (Pewarisan)

**Konsep**: Kelas anak mewarisi seluruh atribut dan method dari kelas induk, lalu menambahkan atau memodifikasi perilaku spesifik.

**Implementasi**:
```
InventoryItem (abstract/concrete base)
├── PerishableItem  (barang mudah rusak — expiry-sensitive)
└── DurableItem     (barang tahan lama — non-expiry)
```

**Apa yang Diwariskan (Parent → Child):**

| Kategori | Detail |
|----------|--------|
| **Atribut** | `sku`, `name`, `type`, `quantity`, `min_stock_threshold`, `unit`, `unit_price`, `supplier_id`, `expiry_date`, `description` |
| **Method Publik** | `addStock()`, `removeStock()`, `isLowStock()`, `getStockStatus()`, `getStockStatusLabel()`, `getConditionStatus()`, `getConditionLabel()`, `generateSku()` |
| **Method Protected** | `validateQuantity()`, `validateStockOut()` |
| **Relasi** | `supplier()` → BelongsTo Supplier, `stockTransactions()` → HasMany StockTransaction |
| **Casts** | `quantity` → integer, `min_stock_threshold` → integer, `unit_price` → decimal, `expiry_date` → date |
| **Fillable** | Semua atribut di atas |

**Perilaku Spesifik Child Class:**

| Child Class | Tambahan |
|-------------|----------|
| **PerishableItem** | • Global scope: `WHERE type = 'perishable'`<br>• `isExpired()` — cek tanggal kedaluwarsa<br>• `removeStock()` override — cegah transaksi expired<br>• `getConditionStatus()` override — evaluasi expiry<br>• `getConditionLabel()` override — label kedaluwarsa |
| **DurableItem** | • Global scope: `WHERE type = 'durable'`<br>• `isUnderWarranty()` — cek umur ≤ 365 hari<br>• `getConditionStatus()` override — evaluasi umur di gudang<br>• `getConditionLabel()` override — label kondisi |

### 2. Encapsulation (Enkapsulasi)

**Konsep**: Menyembunyikan detail implementasi internal dan hanya mengekspos interface yang aman untuk manipulasi data.

**Implementasi — Validasi Multi-Layer:**

```php
// ╔══════════════════════════════════════════════════════╗
// ║  LAYER 1: Public Interface (hanya ini yang dipanggil) ║
// ╚══════════════════════════════════════════════════════╝
public function addStock(int $amount): void    // Satu-satunya cara tambah stok
public function removeStock(int $amount): void // Satu-satunya cara kurang stok

// ╔══════════════════════════════════════════════════════╗
// ║  LAYER 2: Protected Validators (internal only)        ║
// ╚══════════════════════════════════════════════════════╝
protected function validateQuantity(int $amount): void
// ↑ Validasi: $amount > 0
// ↑ Throw InvalidArgumentException jika ≤ 0

protected function validateStockOut(int $amount): void
// ↑ Validasi: $amount ≤ $this->quantity
// ↑ Throw RuntimeException jika stok tidak mencukupi

// ╔══════════════════════════════════════════════════════╗
// ║  LAYER 3: PerishableItem Override (expiry check)      ║
// ╚══════════════════════════════════════════════════════╝
public function removeStock(int $amount): void  // Override di PerishableItem
// ↑ Sebelum parent::removeStock():
// ↑   if ($this->isExpired()) throw RuntimeException
// ↑ Lalu panggil parent::removeStock()
```

**Mengapa Ini Penting:**
- **Integritas Data** — Tidak ada jalan pintas untuk mengubah `$item->quantity` secara langsung
- **Konsistensi** — Setiap perubahan stok melalui jalur validasi yang sama
- **Keamanan** — Method `protected` tidak bisa dipanggil dari Controller/View
- **Maintainability** — Perubahan logika validasi cukup di satu tempat

### 3. Polymorphism (Polimorfisme)

**Konsep**: Satu interface, banyak implementasi. Method yang sama dipanggil tapi menghasilkan perilaku berbeda tergantung tipe objek.

**Implementasi — Evaluasi Kondisi Barang:**

<table>
<tr>
<th>Method</th>
<th>InventoryItem (Parent)</th>
<th>PerishableItem</th>
<th>DurableItem</th>
</tr>
<tr>
<td><code>getConditionStatus()</code></td>
<td>Delegasi ke child via <code>match($this->type)</code></td>
<td>

| Expiry | Status |
|--------|--------|
| Tidak ada | `secondary` |
| Sudah lewat | `danger` |
| ≤ 7 hari | `warning` |
| > 7 hari | `success` |

</td>
<td>

| Umur | Status |
|------|--------|
| Tidak diketahui | `secondary` |
| > 730 hari | `danger` |
| > 365 hari | `warning` |
| ≤ 365 hari | `success` |

</td>
</tr>
<tr>
<td><code>getConditionLabel()</code></td>
<td>Delegasi ke child via <code>match($this->type)</code></td>
<td>

| Expiry | Label |
|--------|-------|
| Tidak ada | "Tanpa Kedaluwarsa" |
| Sudah lewat | "Kedaluwarsa (X hari lalu)" |
| ≤ 7 hari | "Segera Kedaluwarsa (X hari)" |
| > 7 hari | "Segar (X hari tersisa)" |

</td>
<td>

| Umur | Label |
|------|-------|
| Tidak diketahui | "Tidak Diketahui" |
| > 730 hari | "Stok Lama (X.X tahun) — Perlu Review" |
| > 365 hari | "Stok Menua (X.X tahun)" |
| ≤ 365 hari | "Kondisi Baik (X hari di gudang)" |

</td>
</tr>
</table>

**Controller Polymorphism — `resolveItem()`:**

```php
// InventoryController::resolveItem()
// Menerima InventoryItem, mengembalikan child class yang sesuai
private function resolveItem(InventoryItem $item): InventoryItem
{
    if ($item->type === 'perishable') {
        return new PerishableItem($item->getAttributes());
    }
    return new DurableItem($item->getAttributes());
}

// Usage (polymorphic dispatch):
$item = $this->resolveItem($item);  
$item->getConditionStatus();  // ← Memanggil versi PerishableItem atau DurableItem
```

### 4. Class Diagram (UML)

```
┌─────────────────────────────────────────┐
│            <<Model>>                     │
│          InventoryItem                   │
│          (items table)                   │
├─────────────────────────────────────────┤
│ + id: bigint                            │
│ + sku: string (unique)                  │
│ + name: string                          │
│ + type: enum[perishable|durable]        │
│ + quantity: integer                     │
│ + min_stock_threshold: integer          │
│ + unit: string                          │
│ + unit_price: decimal                   │
│ + supplier_id: bigint (FK, nullable)    │
│ + expiry_date: date (nullable)          │
│ + description: text (nullable)          │
│ + created_at: timestamp                 │
│ + updated_at: timestamp                 │
├─────────────────────────────────────────┤
│ + supplier(): BelongsTo                 │
│ + stockTransactions(): HasMany          │
│ + addStock(amount: int): void           │
│ + removeStock(amount: int): void        │
│ + isLowStock(): bool                    │
│ + getStockStatus(): string              │
│ + getStockStatusLabel(): string         │
│ + getConditionStatus(): string          │ ← Polymorphic
│ + getConditionLabel(): string           │ ← Polymorphic
│ + generateSku(type: string): string     │
│ # validateQuantity(amount: int): void   │ ← Encapsulated
│ # validateStockOut(amount: int): void   │ ← Encapsulated
└──────────┬──────────┬───────────────────┘
           │          │
           │ extends  │ extends
           ▼          ▼
┌──────────────────┐ ┌──────────────────────┐
│ PerishableItem   │ │ DurableItem          │
│ (scope: type=    │ │ (scope: type=durable)│
│  perishable)     │ │                      │
├──────────────────┤ ├──────────────────────┤
│ + isExpired():   │ │ + isUnderWarranty(): │
│   bool           │ │   bool               │
│ + removeStock()  │ │ + getCondition       │
│   override       │ │   Status(): string   │
│ + getCondition   │ │   override           │
│   Status(): str  │ │ + getCondition       │
│   override       │ │   Label(): string    │
│ + getCondition   │ │   override           │
│   Label(): str   │ │                      │
│   override       │ │                      │
└──────────────────┘ └──────────────────────┘

┌─────────────────────┐     ┌─────────────────────────┐
│     Supplier        │     │   StockTransaction      │
│  (suppliers table)  │     │ (stock_transactions)    │
├─────────────────────┤     ├─────────────────────────┤
│ + id: bigint        │     │ + id: bigint            │
│ + name: string      │     │ + item_id: bigint (FK)  │
│ + contact_person    │     │ + type: enum[in|out]    │
│ + email: string     │     │ + quantity: integer     │
│ + phone: string     │     │ + reference_number: str │
│ + address: text     │     │ + notes: text           │
├─────────────────────┤     │ + user_id: bigint (FK)  │
│ + items(): HasMany  │     ├─────────────────────────┤
└─────────────────────┘     │ + item(): BelongsTo     │
                            │ + user(): BelongsTo     │
                            │ + generateRefNum(): str │
                            └─────────────────────────┘

        ┌──────────────────────────────┐
        │           User               │
        │       (users table)          │
        ├──────────────────────────────┤
        │ + id: bigint                 │
        │ + name: string               │
        │ + email: string (unique)     │
        │ + password: string (hashed)  │
        │ + email_verified_at: datetime│
        │ + remember_token: string     │
        └──────────────────────────────┘
```

---

## 🧮 Algoritma & Logika Bisnis

### 6.1 Algoritma Stock-In (Barang Masuk)

```
┌─────────────────────────────────────┐
│ FUNCTION stockIn(item, quantity)     │
├─────────────────────────────────────┤
│                                      │
│  INPUT:                              │
│    item: InventoryItem              │
│    quantity: integer                 │
│                                      │
│  PROCESS:                            │
│  ┌──────────────────────────────┐   │
│  │ 1. VALIDASI INPUT             │   │
│  │    IF quantity < 1 THEN       │   │
│  │      THROW "Quantity must     │   │
│  │             be > 0"           │   │
│  │    END IF                     │   │
│  └──────────────────────────────┘   │
│              ↓                       │
│  ┌──────────────────────────────┐   │
│  │ 2. BEGIN DATABASE TRANSACTION │   │
│  └──────────────────────────────┘   │
│              ↓                       │
│  ┌──────────────────────────────┐   │
│  │ 3. UPDATE STOK                │   │
│  │    item.quantity += quantity  │   │
│  │    item.save()                │   │
│  └──────────────────────────────┘   │
│              ↓                       │
│  ┌──────────────────────────────┐   │
│  │ 4. GENERATE REFERENCE NUMBER  │   │
│  │    prefix = "IN"              │   │
│  │    date = today (Ymd)         │   │
│  │    seq = count_today + 1      │   │
│  │    ref = "IN-{date}-{seq:04}" │   │
│  └──────────────────────────────┘   │
│              ↓                       │
│  ┌──────────────────────────────┐   │
│  │ 5. CATAT TRANSAKSI            │   │
│  │    StockTransaction.create({  │   │
│  │      item_id: item.id         │   │
│  │      type: "in"               │   │
│  │      quantity: quantity       │   │
│  │      reference_number: ref    │   │
│  │      notes: notes             │   │
│  │      user_id: auth()->id()    │   │
│  │    })                         │   │
│  └──────────────────────────────┘   │
│              ↓                       │
│  ┌──────────────────────────────┐   │
│  │ 6. COMMIT TRANSACTION         │   │
│  └──────────────────────────────┘   │
│                                      │
│  OUTPUT:                             │
│    ✅ item.quantity bertambah        │
│    ✅ transaksi tercatat             │
└─────────────────────────────────────┘
```

**Kompleksitas: O(1) + 2 DB queries**

### 6.2 Algoritma Stock-Out (Barang Keluar)

```
┌──────────────────────────────────────────────────┐
│ FUNCTION stockOut(item, quantity)                 │
├──────────────────────────────────────────────────┤
│                                                   │
│  INPUT:                                           │
│    item: InventoryItem                            │
│    quantity: integer                              │
│                                                   │
│  PROCESS:                                         │
│  ┌───────────────────────────────────────────┐   │
│  │ 1. VALIDASI INPUT                          │   │
│  │    IF quantity < 1 THEN                    │   │
│  │      THROW "Quantity must be > 0"          │   │
│  │    END IF                                   │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 2. CEK POLIMORFISME — RESOLVE ITEM         │   │
│  │    IF item.type == "perishable" THEN       │   │
│  │      item = new PerishableItem(...)        │   │
│  │    ELSE                                     │   │
│  │      item = new DurableItem(...)           │   │
│  │    END IF                                   │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 3. [KHUSUS PERISHABLE] CEK KEDALUWARSA     │   │
│  │    IF item.isExpired() THEN                │   │
│  │      THROW "Tidak dapat mengeluarkan       │   │
│  │             barang kedaluwarsa"            │   │
│  │    END IF                                   │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 4. CEK KECUKUPAN STOK (ENKAPSULASI)        │   │
│  │    IF quantity > item.quantity THEN        │   │
│  │      THROW "Stok tidak mencukupi!          │   │
│  │             Tersedia: {qty},               │   │
│  │             diminta: {quantity}"           │   │
│  │    END IF                                   │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 5. BEGIN DB TRANSACTION                    │   │
│  │ 6. UPDATE STOK: item.quantity -= quantity │   │
│  │ 7. GENERATE REF NUMBER (prefix="OUT")      │   │
│  │ 8. CATAT TRANSAKSI (type="out")           │   │
│  │ 9. COMMIT                                  │   │
│  └───────────────────────────────────────────┘   │
│                                                   │
│  ERROR HANDLING:                                  │
│    CATCH RuntimeException → return error message │
│                                                   │
│  OUTPUT:                                          │
│    ✅ item.quantity berkurang                     │
│    ✅ transaksi tercatat                          │
│    ❌ DITOLAK jika expired                        │
│    ❌ DITOLAK jika stok tidak cukup               │
└──────────────────────────────────────────────────┘
```

**Kompleksitas: O(1) + 3 DB queries + validasi kondisional**

### 6.3 Algoritma SKU Auto-Generate

```
┌──────────────────────────────────────────────────┐
│ FUNCTION generateSku(type: string): string       │
├──────────────────────────────────────────────────┤
│                                                   │
│  INPUT: type ∈ {"perishable", "durable"}         │
│                                                   │
│  PROCESS:                                         │
│  ┌───────────────────────────────────────────┐   │
│  │ 1. TENTUKAN PREFIX BERDASARKAN TIPE        │   │
│  │    prefix = SWITCH type:                  │   │
│  │      "perishable" → "PRS"                 │   │
│  │      "durable"    → "DRB"                 │   │
│  │      default      → "INV"                 │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 2. CARI SKU TERAKHIR DENGAN TIPE SAMA       │   │
│  │    last = SELECT * FROM items               │   │
│  │           WHERE type = {type}               │   │
│  │           ORDER BY id DESC                  │   │
│  │           LIMIT 1                           │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 3. EKSTRAK NOMOR SEKUENSIAL                 │   │
│  │    IF last EXISTS THEN                      │   │
│  │      num = INT(SUBSTR(last.sku, -6)) + 1   │   │
│  │    ELSE                                     │   │
│  │      num = 1                                │   │
│  │    END IF                                   │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 4. GENERATE SKU BARU                        │   │
│  │    sku = prefix + PAD_LEFT(num, 6, "0")    │   │
│  │    // Contoh: PRS000007, DRB000009          │   │
│  └───────────────────────────────────────────┘   │
│                                                   │
│  OUTPUT:                                          │
│    "PRS000001" (perishable pertama)              │
│    "DRB000042" (durable ke-42)                   │
│                                                   │
│  TIME COMPLEXITY: O(1)                           │
│  FORMAT: PREFIX + 6-digit zero-padded number     │
└──────────────────────────────────────────────────┘
```

### 6.4 Algoritma Low-Stock Detection

```
┌──────────────────────────────────────────────────┐
│ FUNCTION isLowStock(): bool                      │
├──────────────────────────────────────────────────┤
│                                                   │
│  RUMUS:                                          │
│    isLowStock = (quantity <= min_stock_threshold) │
│                                                   │
│  IMPLEMENTASI DI DASHBOARD:                       │
│  ┌───────────────────────────────────────────┐   │
│  │ 1. AMBIL SEMUA ITEM                        │   │
│  │    items = InventoryItem::all()            │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 2. FILTER LOW STOCK                        │   │
│  │    lowStockItems = items.filter(           │   │
│  │      fn(item) => item.isLowStock()         │   │
│  │    )                                       │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 3. FILTER OUT OF STOCK (subset)            │   │
│  │    outOfStock = items.filter(             │   │
│  │      fn(item) => item.quantity <= 0       │   │
│  │    )                                       │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 4. TAMPILKAN ALERT DI DASHBOARD             │   │
│  │    IF lowStockItems is NOT empty:          │   │
│  │      Tampilkan banner peringatan oranye    │   │
│  │      Tampilkan tabel low-stock items       │   │
│  │    END IF                                   │   │
│  └───────────────────────────────────────────┘   │
│                                                   │
│  STATUS CLASSIFICATION:                           │
│    quantity <= 0                        → "Habis"│
│    0 < quantity <= min_stock_threshold   → "Stok  │
│                                             Rendah"│
│    quantity > min_stock_threshold        → "Terse-│
│                                             dia"  │
│                                                   │
│  BADGE COLOR (getStockStatus):                    │
│    "Habis"      → bg-danger (red)                │
│    "Stok Rendah" → bg-warning (orange)           │
│    "Tersedia"   → bg-success (green)             │
└──────────────────────────────────────────────────┘
```

### 6.5 Algoritma Expiry Evaluation (Perishable)

```
┌──────────────────────────────────────────────────┐
│ FUNCTION getConditionStatus(): string            │
│        [PerishableItem override]                 │
├──────────────────────────────────────────────────┤
│                                                   │
│  INPUT:                                           │
│    this.expiry_date: date (nullable)              │
│    now = Carbon::now()                           │
│                                                   │
│  PROCESS:                                         │
│  ┌───────────────────────────────────────────┐   │
│  │ 1. CEK APAKAH ADA TANGGAL KEDALUWARSA      │   │
│  │    IF expiry_date IS NULL THEN             │   │
│  │      RETURN "secondary"                    │   │
│  │    END IF                                   │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 2. PARSE TANGGAL                           │   │
│  │    expiry = Carbon::parse(expiry_date)     │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 3. CEK APAKAH SUDAH LEWAT                  │   │
│  │    IF expiry.isPast() THEN                 │   │
│  │      RETURN "danger" // EXPIRED            │   │
│  │    END IF                                   │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 4. CEK APAKAH ≤ 7 HARI LAGI                │   │
│  │    daysUntilExpiry = expiry.diffInDays(now) │   │
│  │    IF daysUntilExpiry <= 7 THEN            │   │
│  │      RETURN "warning" // EXPIRING SOON     │   │
│  │    END IF                                   │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 5. AMAN — MASIH SEGAR                      │   │
│  │    RETURN "success" // FRESH               │   │
│  └───────────────────────────────────────────┘   │
│                                                   │
│  DECISION TREE:                                   │
│                                                    │
│    expiry_date == null?                            │
│      ├── YES → "secondary" (gray)                  │
│      └── NO  →                                     │
│            expiry.isPast()?                        │
│              ├── YES → "danger" (red) — EXPIRED    │
│              └── NO  →                             │
│                    daysUntilExpiry ≤ 7?            │
│                      ├── YES → "warning" (orange)  │
│                      └── NO  → "success" (green)   │
│                                                    │
│  TIME COMPLEXITY: O(1)                            │
│  THRESHOLD WARNING: 7 hari sebelum expired        │
└──────────────────────────────────────────────────┘
```

### 6.6 Algoritma Condition Evaluation (Durable)

```
┌──────────────────────────────────────────────────┐
│ FUNCTION getConditionStatus(): string            │
│        [DurableItem override]                    │
├──────────────────────────────────────────────────┤
│                                                   │
│  INPUT:                                           │
│    this.created_at: timestamp (nullable)          │
│    now = Carbon::now()                           │
│                                                   │
│  PROCESS:                                         │
│  ┌───────────────────────────────────────────┐   │
│  │ 1. CEK APAKAH ADA CREATED_AT               │   │
│  │    IF created_at IS NULL THEN              │   │
│  │      RETURN "secondary"                    │   │
│  │    END IF                                   │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 2. HITUNG UMUR DI GUDANG (DALAM HARI)      │   │
│  │    ageInDays = Carbon::parse(created_at)   │   │
│  │                .diffInDays(now)             │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 3. EVALUASI KONDISI                        │   │
│  │    IF ageInDays > 730 THEN (2+ tahun)      │   │
│  │      RETURN "danger" // VERY OLD STOCK     │   │
│  │    ELSE IF ageInDays > 365 THEN (1+ tahun) │   │
│  │      RETURN "warning" // AGING STOCK       │   │
│  │    ELSE                                    │   │
│  │      RETURN "success" // NORMAL            │   │
│  │    END IF                                   │   │
│  └───────────────────────────────────────────┘   │
│                                                   │
│  DECISION TREE:                                   │
│                                                    │
│    created_at == null?                             │
│      ├── YES → "secondary" (gray)                  │
│      └── NO  →                                     │
│            ageInDays > 730?                        │
│              ├── YES → "danger" (red) — VERY OLD   │
│              └── NO  →                             │
│                    ageInDays > 365?                │
│                      ├── YES → "warning" (orange)  │
│                      └── NO  → "success" (green)   │
│                                                    │
│  THRESHOLDS:                                      │
│    ≤ 365 hari → Kondisi baik                      │
│    366-730 hari → Stok menua (perlu perhatian)    │
│    > 730 hari → Stok lama (perlu review)          │
│                                                   │
│  TIME COMPLEXITY: O(1)                            │
└──────────────────────────────────────────────────┘
```

### 6.7 Algoritma Reference Number Generation

```
┌──────────────────────────────────────────────────┐
│ FUNCTION generateReferenceNumber(type): string   │
├──────────────────────────────────────────────────┤
│                                                   │
│  INPUT: type ∈ {"in", "out"}                     │
│                                                   │
│  PROCESS:                                         │
│  ┌───────────────────────────────────────────┐   │
│  │ 1. TENTUKAN PREFIX                         │   │
│  │    prefix = type == "in" ? "IN" : "OUT"    │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 2. FORMAT TANGGAL HARI INI                 │   │
│  │    date = now()->format("Ymd")            │   │
│  │    // Contoh: "20250620"                   │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 3. HITUNG SEQUENCE HARI INI                │   │
│  │    count = COUNT(*) FROM stock_transactions │   │
│  │            WHERE DATE(created_at) = today   │   │
│  │              AND type = {type}              │   │
│  │    seq = count + 1                         │   │
│  └───────────────────────────────────────────┘   │
│              ↓                                    │
│  ┌───────────────────────────────────────────┐   │
│  │ 4. FORMAT REFERENCE NUMBER                 │   │
│  │    ref = "{prefix}-{date}-{seq:04}"        │   │
│  │    // Contoh: "IN-20250620-0042"           │   │
│  │    //         "OUT-20250620-0015"          │   │
│  └───────────────────────────────────────────┘   │
│                                                   │
│  OUTPUT:                                          │
│    "IN-20250620-0001" (transaksi masuk pertama)  │
│    "OUT-20250620-0003" (transaksi keluar ke-3)   │
│                                                   │
│  FORMAT: PREFIX-YYYYMMDD-SEQUENCE(4 digit)        │
│  UNIQUENESS: Dijamin oleh sequence per hari       │
└──────────────────────────────────────────────────┘
```

---

## 🔄 Sequence Diagram (UML)

### Sequence: Stock-In Transaction

```
User          Browser       Controller        Item Model     DB
 │               │               │                │           │
 │  Click "IN"   │               │                │           │
 │──────────────>│               │                │           │
 │               │ GET /items/1/ │                │           │
 │               │   stock-in    │                │           │
 │               │──────────────>│                │           │
 │               │               │ resolveItem()  │           │
 │               │               │───────────────>│           │
 │               │               │<───────────────│           │
 │               │   view(...)   │                │           │
 │               │<──────────────│                │           │
 │   Form Page   │               │                │           │
 │<──────────────│               │                │           │
 │               │               │                │           │
 │  Submit form  │               │                │           │
 │──────────────>│               │                │           │
 │               │ POST /items/1/│                │           │
 │               │   stock-in    │                │           │
 │               │──────────────>│                │           │
 │               │               │                │           │
 │               │               │ validate(qty>0)│           │
 │               │               │────────────────│           │
 │               │               │                │           │
 │               │               │ BEGIN TRANSACTION          │
 │               │               │────────────────────────────>
 │               │               │                │           │
 │               │               │ addStock(qty)   │           │
 │               │               │───────────────>│           │
 │               │               │ validateQty()   │           │
 │               │               │ quantity += qty │           │
 │               │               │ save()          │           │
 │               │               │<───────────────│           │
 │               │               │                │           │
 │               │               │ generateRefNum()│           │
 │               │               │───────────────>│           │
 │               │               │<──── ref num ───│           │
 │               │               │                │           │
 │               │               │ create(trx)     │           │
 │               │               │────────────────────────────>
 │               │               │                         INSERT
 │               │               │<────────────────────────────
 │               │               │                │           │
 │               │               │ COMMIT                     │
 │               │               │────────────────────────────>
 │               │               │                │           │
 │               │  redirect +   │                │           │
 │               │  success msg  │                │           │
 │               │<──────────────│                │           │
 │   Success!    │               │                │           │
 │<──────────────│               │                │           │
```

---

## 🔁 State Machine Diagram

### Item Stock State Machine

```
                         ┌──────────┐
                         │  CREATE   │
                         │  (qty=n)  │
                         └─────┬─────┘
                               │
                               ▼
                    ┌─────────────────────┐
                    │                     │
                    │     TERSEDIA        │
                    │  (qty > threshold)  │
                    │                     │
                    └──┬──────────┬───────┘
                       │          │
          stock-out    │          │  stock-in
          (qty ↓)      │          │  (qty ↑)
                       │          │
                       ▼          ▼
              ┌─────────────┐  ┌─────────────┐
              │ STOK RENDAH │  │  TERSEDIA   │
              │ (qty ≤      │  │ (tetap OK)  │
              │  threshold) │  └─────────────┘
              └──┬──────┬───┘
                 │      │
    stock-out    │      │  stock-in
    (qty=0)      │      │
                 │      │
                 ▼      ▼
            ┌──────────────┐  ┌─────────────┐
            │    HABIS      │  │ STOK RENDAH │
            │  (qty = 0)    │  │  tapi aman  │
            └───────┬───────┘  └─────────────┘
                    │
       stock-in     │
       (restock)    │
                    │
                    ▼
              ┌─────────────┐
              │  TERSEDIA / │
              │ STOK RENDAH │
              │ (tergantung │
              │   qty baru) │
              └─────────────┘


### Perishable Item Lifecycle

    ┌──────────┐
    │  CREATE   │
    │ +expiry   │
    └─────┬─────┘
          │
          ▼
    ┌──────────┐     time passes      ┌──────────────┐
    │  SEGAR   │─────────────────────>│ HAMPIR EXP.  │
    │  (green) │                      │  (warning)   │
    └────┬─────┘                      └──────┬───────┘
         │                                   │
         │ stock-out OK                      │ stock-out
         │                                   │ masih OK
         │                                   │
         │                                   ▼
         │                            ┌──────────────┐
         │                            │  KEDALUWARSA │
         │                            │   (danger)   │
         │                            └──────┬───────┘
         │                                   │
         │                                   │ stock-out
         │                                   │ ❌ DITOLAK
         │                                   │
         └───────────────────────────────────┘
``` 

---

## 🗄 Struktur Database (ERD)

```
┌──────────────────────┐       ┌──────────────────────────┐
│       users          │       │       suppliers          │
├──────────────────────┤       ├──────────────────────────┤
│ PK  id               │       │ PK  id                   │
│     name             │       │     name                 │
│     email (unique)   │       │     contact_person       │
│     email_verified_at│       │     email (unique)       │
│     password (hashed)│       │     phone                │
│     remember_token   │       │     address (text)       │
│     created_at       │       │     created_at           │
│     updated_at       │       │     updated_at           │
└──────┬───────────────┘       └──────────┬───────────────┘
       │ 1                                │ 1
       │                                 │
       │ hasMany                         │ hasMany
       │                                 │
       ▼                                 ▼
┌──────────────────────────────────────────────────────────┐
│                        items                              │
├──────────────────────────────────────────────────────────┤
│ PK  id                                                    │
│     sku (unique)          ← Auto: PRS000001 / DRB000001   │
│     name                                                  │
│     type (enum)           ← "perishable" | "durable"      │
│     quantity (int)        ← Stok real-time                │
│     min_stock_threshold   ← Ambang batas stok rendah      │
│     unit                  ← Satuan: pcs, kg, karton, dll  │
│     unit_price (decimal)  ← Harga satuan                  │
│ FK  supplier_id           ← NULLABLE → suppliers.id       │
│     expiry_date (date)    ← NULLABLE (hanya perishable)   │
│     description (text)    ← NULLABLE                      │
│     created_at, updated_at                                │
└──────────────────────────┬────────────────────────────────┘
                           │ 1
                           │
                           │ hasMany
                           │
                           ▼
┌──────────────────────────────────────────────────────────┐
│                  stock_transactions                       │
├──────────────────────────────────────────────────────────┤
│ PK  id                                                    │
│ FK  item_id              ← CASCADE ON DELETE              │
│     type (enum)          ← "in" | "out"                  │
│     quantity (int)                                        │
│     reference_number     ← Auto: IN-20250620-0001         │
│     notes (text)         ← NULLABLE                       │
│ FK  user_id              ← NULLABLE → users.id            │
│     created_at, updated_at                                │
└──────────────────────────────────────────────────────────┘


Relationships:
┌──────────────────────────────────────────────────┐
│ users                                              │
│   1 ──── hasMany ──── * stock_transactions        │
│                                                    │
│ suppliers                                          │
│   1 ──── hasMany ──── * items                      │
│                                                    │
│ items                                              │
│   1 ──── hasMany ──── * stock_transactions        │
│   * ──── belongsTo ──── 1 supplier                 │
│                                                    │
│ stock_transactions                                 │
│   * ──── belongsTo ──── 1 item                     │
│   * ──── belongsTo ──── 1 user                     │
└──────────────────────────────────────────────────┘
```

---

## 🛠 Tech Stack

| Teknologi | Versi | Kegunaan |
|-----------|-------|----------|
| **PHP** | 8.3+ | Bahasa pemrograman backend |
| **Laravel** | 13.x | Framework MVC |
| **SQLite** | 3 | Database development |
| **Bootstrap** | 5.3.3 | CSS Framework (via CDN) |
| **Bootstrap Icons** | 1.11.3 | Icon library (via CDN) |
| **Carbon** | 3.x | Date/time manipulation |
| **Eloquent** | — | ORM (Object-Relational Mapping) |
| **Blade** | — | Template engine |

---

## 🚀 Instalasi & Menjalankan

### Prasyarat
- **PHP 8.3** atau lebih tinggi
- **Composer** (PHP package manager)

### Langkah Cepat

```bash
# 1. Clone repository
git clone https://github.com/anangdarul/inventaris.git
cd inventaris

# 2. Install dependencies PHP
composer install

# 3. Setup environment
copy .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Jalankan migrasi database + seed data demo
php artisan migrate:fresh --seed

# 6. Jalankan development server
php artisan serve
```

Aplikasi akan berjalan di **http://127.0.0.1:8000**

### Menggunakan Laragon (Windows)

Cukup tempatkan folder proyek di `D:\laragon\www\inventory-manager`, pastikan PHP 8.3 aktif:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

### Environment Variables (.env)

```ini
APP_NAME="Inventory Manager"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=sqlite
# Untuk MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=inventory
# DB_USERNAME=root
# DB_PASSWORD=

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
```

---

## 📁 Struktur Direktori

```
inventory-manager/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Auth/
│   │       │   └── AuthController.php            # Login, Register, Logout
│   │       ├── Controller.php                     # Base Controller
│   │       ├── DashboardController.php            # Statistik + Alert + Grafik
│   │       ├── InventoryController.php            # CRUD Barang + Stock In/Out
│   │       ├── StockTransactionController.php     # Riwayat Transaksi
│   │       └── SupplierController.php             # CRUD Supplier
│   ├── Models/
│   │   ├── InventoryItem.php     # ★ Parent Class (OOP: Inheritance Base)
│   │   ├── PerishableItem.php    # ★ Child Class (OOP: Expiry Polymorphism)
│   │   ├── DurableItem.php       # ★ Child Class (OOP: Age Polymorphism)
│   │   ├── StockTransaction.php  # Model Transaksi Stok
│   │   ├── Supplier.php          # Model Supplier
│   │   └── User.php              # Model User (Autentikasi)
│   └── Providers/
├── bootstrap/
│   └── app.php                   # Application bootstrap + middleware config
├── config/
│   └── auth.php                  # Authentication configuration
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2025_01_01_000000_create_suppliers_table.php
│   │   ├── 2025_01_01_000001_create_items_table.php
│   │   └── 2025_01_01_000002_create_stock_transactions_table.php
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   └── DemoDataSeeder.php    # 5 Supplier + 14 Item + Sample Transaksi
│   └── database.sqlite           # SQLite database file
├── resources/
│   └── views/
│       ├── welcome.blade.php     # Landing page publik
│       ├── dashboard.blade.php   # Dashboard admin
│       ├── auth/
│       │   ├── login.blade.php   # Form login
│       │   └── register.blade.php # Form registrasi
│       ├── items/
│       │   ├── index.blade.php   # Daftar barang + filter
│       │   ├── create.blade.php  # Form tambah barang
│       │   ├── edit.blade.php    # Form edit barang
│       │   └── show.blade.php    # Detail barang + riwayat
│       ├── suppliers/
│       │   ├── index.blade.php   # Daftar supplier
│       │   ├── create.blade.php  # Form tambah supplier
│       │   ├── edit.blade.php    # Form edit supplier
│       │   └── show.blade.php    # Detail supplier
│       ├── transactions/
│       │   ├── index.blade.php   # Riwayat transaksi + filter
│       │   └── create.blade.php  # Form stock-in/out
│       └── layouts/
│           ├── app.blade.php     # Layout sidebar (authenticated)
│           └── auth.blade.php    # Layout centered (guest/auth forms)
├── routes/
│   ├── web.php                   # Web routes + auth middleware
│   └── console.php               # Artisan commands
├── .env                          # Environment configuration
├── .env.example                  # Environment template
├── composer.json                 # PHP dependencies
├── artisan                       # Laravel CLI
└── README.md                     # ← Dokumentasi ini
```

---

## 📖 Panduan Penggunaan Lengkap

Panduan ini akan memandu Anda langkah demi langkah menggunakan seluruh fitur sistem, mulai dari registrasi hingga mengelola inventaris gudang secara profesional.

---

### 0. Sebelum Memulai

Pastikan server sudah berjalan:
```bash
php artisan serve
```
Buka browser dan akses **http://127.0.0.1:8000**

> Jika ini pertama kali, jalankan dulu `php artisan migrate:fresh --seed` untuk membuat database dan mengisi data demo.

---

### 1. Membuat Akun (Registrasi)

Buka **http://127.0.0.1:8000/register** atau klik tombol **Daftar** di landing page.

| Langkah | Tindakan |
|---------|----------|
| 1 | Masukkan **Nama Lengkap** (contoh: Budi) |
| 2 | Masukkan **Email** yang valid (contoh: budi@email.com) |
| 3 | Masukkan **Password** (minimal 8 karakter) |
| 4 | Ulangi password di kolom **Konfirmasi Password** |
| 5 | Klik tombol **Daftar Akun** |

✅ Setelah berhasil, Anda otomatis login dan diarahkan ke Dashboard.

> **Atau gunakan akun demo:** `admin@inventory.local` / `password`

---

### 2. Memahami Dashboard

Dashboard adalah halaman utama setelah login. Di sini Anda bisa melihat:

**Bagian Atas — 6 Kartu Statistik:**
| Kartu | Artinya |
|-------|---------|
| **Total Barang** | Jumlah jenis/SKU barang yang terdaftar di sistem |
| **Total Qty** | Jumlah seluruh stok dari semua barang digabung |
| **Nilai Inventaris** | Total nilai uang dari seluruh stok (Qty × Harga Satuan) |
| **Supplier** | Jumlah pemasok yang terdaftar |
| **Stok Masuk (Bulan Ini)** | Total kuantitas barang yang masuk bulan ini |
| **Stok Keluar (Bulan Ini)** | Total kuantitas barang yang keluar bulan ini |

**Bagian Tengah — Alert/Peringatan:**
- **Banner Oranye** — Muncul jika ada barang yang stoknya di bawah batas minimum. Segera lakukan restock!
- **Banner Merah** — Muncul jika ada barang perishable yang sudah atau hampir kedaluwarsa.

**Bagian Bawah:**
- **Tabel Stok Rendah** — Daftar barang bermasalah, bisa langsung klik tombol hijau (+) untuk Stock In
- **Pie Chart** — Perbandingan jumlah barang Perishable vs Durable
- **Transaksi Terbaru** — 8 transaksi terakhir yang terjadi

---

### 3. Cara Menambahkan Barang Baru

**Buka halaman:** Klik menu **Data Barang** di sidebar kiri, lalu klik tombol **+ Tambah Barang** di kanan atas.

**Form yang harus diisi:**

| Kolom | Cara Mengisi | Contoh | Wajib? |
|-------|-------------|--------|--------|
| **Nama Barang** | Nama produk/spesifikasi barang | "Susu UHT Full Cream 1L" | ✅ Ya |
| **Tipe Barang** | Pilih dropdown: **Perishable** (mudah rusak seperti makanan/minuman/obat) atau **Durable** (tahan lama seperti elektronik/alat/bahan bangunan) | Perishable | ✅ Ya |
| **Jumlah Stok Awal** | Isi berapa banyak stok awal saat barang pertama masuk | 50 | ✅ Ya |
| **Batas Minimum Stok** | Angka peringatan — bila stok ≤ angka ini, sistem akan memberi notifikasi | 10 | ✅ Ya |
| **Satuan** | Unit barang: pcs, kg, karton, sak, liter, dll | karton | ✅ Ya |
| **Harga Satuan** | Harga per unit dalam Rupiah (tanpa Rp dan titik) | 185000 | ✅ Ya |
| **Supplier** | Pilih dari dropdown supplier yang sudah terdaftar (opsional, bisa dikosongkan) | PT Sumber Pangan | ❌ Tidak |
| **Tanggal Kedaluwarsa** | Hanya untuk Perishable — pilih tanggal dari datepicker. Untuk Durable biarkan kosong | 2026-07-15 | ❌ Tidak |
| **Deskripsi** | Keterangan tambahan tentang barang | "Susu UHT kemasan 1L, isi 12 pcs/karton" | ❌ Tidak |

**Setelah submit:**
- SKU akan otomatis dibuat (contoh: `PRS000007` untuk perishable baru, `DRB000009` untuk durable baru)
- Jika stok awal > 0, transaksi Stock In otomatis tercatat
- Anda diarahkan kembali ke daftar barang dengan pesan sukses

---

### 4. Cara Menambah Stok (Stock In)

Gunakan ini ketika ada barang masuk dari supplier / restock.

**Cara 1 — Dari Halaman Daftar Barang:**
1. Buka menu **Data Barang** di sidebar
2. Cari barang yang ingin ditambah stoknya
3. Klik tombol **hijau (+)** di kolom Aksi

**Cara 2 — Dari Halaman Detail Barang:**
1. Buka detail barang (klik ikon mata 👁️)
2. Klik tombol **Stock In** di kanan atas

**Cara 3 — Dari Dashboard:**
1. Di tabel "Barang Stok Rendah", klik tombol **hijau (+)** langsung

**Form Stock In:**
| Kolom | Isi |
|-------|-----|
| **Jumlah** | Angka stok yang masuk (harus ≥ 1). Contoh: 25 |
| **Catatan** | Opsional — misal "Restock dari supplier", "Kiriman gudang pusat" |

✅ Klik **Simpan** → Stok bertambah, transaksi tercatat otomatis dengan nomor referensi.

---

### 5. Cara Mengurangi Stok (Stock Out)

Gunakan ini ketika barang keluar dari gudang (dikirim, dijual, dipakai).

**Cara:**
1. Buka daftar barang, cari barang yang akan dikurangi
2. Klik tombol **oranye (-)** di kolom Aksi
3. Atau dari halaman detail barang, klik **Stock Out**

**Form Stock Out:**
| Kolom | Isi |
|-------|-----|
| **Jumlah** | Angka stok yang keluar. Contoh: 10 |
| **Catatan** | Opsional — misal "Pengiriman ke cabang Bandung" |

**Validasi otomatis — Transaksi akan DITOLAK jika:**
- ❌ Jumlah yang diminta > stok yang tersedia
- ❌ Barang adalah Perishable dan sudah KEDALUWARSA
- ❌ Jumlah ≤ 0

Jika ditolak, sistem menampilkan pesan error yang jelas (contoh: "Stok tidak mencukupi! Tersedia: 5, diminta: 10").

---

### 6. Cara Melihat Detail Barang

1. Di daftar barang, klik **nama barang** (hyperlink biru) atau ikon **mata 👁️**
2. Halaman detail menampilkan:
   - Informasi lengkap barang (SKU, tipe, stok, harga, supplier, dll)
   - **Status Stok** — badge warna: hijau (tersedia), oranye (rendah), merah (habis)
   - **Kondisi Barang** — badge khusus:
     - Perishable: menampilkan status kedaluwarsa (Segar / Hampir Expired / Expired)
     - Durable: menampilkan umur di gudang (Kondisi Baik / Menua / Stok Lama)
   - **Nilai Total** — Stok × Harga Satuan
   - **Riwayat Transaksi** — tabel di sebelah kanan berisi semua transaksi masuk/keluar barang ini

---

### 7. Cara Mengedit Barang

1. Di daftar barang, klik ikon **pensil ✏️** 
2. Form edit akan tampil dengan data yang sudah terisi
3. Ubah field yang diperlukan (nama, batas minimum, harga, supplier, dll)
4. **Penting:** Jika mengubah tipe dari Perishable ke Durable, tanggal kedaluwarsa akan otomatis dihapus
5. Klik **Simpan**

> ⚠️ Jumlah stok TIDAK bisa diubah langsung via edit. Gunakan Stock In / Stock Out untuk mengubah stok.

---

### 8. Cara Menghapus Barang

1. Di daftar barang, klik ikon **tong sampah 🗑️** 
2. Konfirmasi dialog "Hapus barang ini?" → Klik OK
3. Barang dan seluruh riwayat transaksinya akan dihapus (cascade delete)

> ⚠️ Hati-hati! Penghapusan tidak bisa dibatalkan. Semua data transaksi terkait juga ikut terhapus.

---

### 9. Cara Mencari & Filter Barang

Di halaman **Data Barang**, terdapat form filter di atas tabel:

| Filter | Fungsi |
|--------|--------|
| **Pencarian** | Ketik nama barang atau kode SKU — pencarian real-time |
| **Tipe** | Dropdown: Semua / Perishable / Durable |
| **Status** | Dropdown: Semua / Stok Rendah / Habis / Tersedia |

Klik **Filter** untuk menerapkan, klik **Reset** untuk menghapus filter.

---

### 10. Cara Mengelola Supplier

**Menambah Supplier:**
1. Klik menu **Supplier** di sidebar
2. Klik **+ Tambah Supplier**
3. Isi:
   - **Nama Supplier** — wajib (contoh: PT Sumber Pangan)
   - **Kontak Person** — opsional (contoh: Budi)
   - **Email** — opsional, harus unik
   - **Telepon** — opsional
   - **Alamat** — opsional
4. Klik **Simpan**

**Melihat Detail Supplier:**
- Klik nama supplier di daftar
- Halaman detail menampilkan info kontak + daftar semua barang dari supplier tersebut

**Mengedit / Menghapus Supplier:**
- Ikon pensil ✏️ untuk edit, ikon tong sampah 🗑️ untuk hapus

---

### 11. Cara Melihat Riwayat Transaksi

1. Klik menu **Riwayat Transaksi** di sidebar
2. Semua transaksi masuk (IN) dan keluar (OUT) ditampilkan dalam tabel dengan:
   - **Ref** — Nomor referensi unik
   - **Tipe** — Badge hijau (IN) atau merah (OUT)
   - **Item** — Nama barang terkait
   - **Qty** — Jumlah transaksi
   - **User** — Siapa yang melakukan transaksi
   - **Tanggal** — Kapan transaksi terjadi

**Filter Transaksi:**
| Filter | Fungsi |
|--------|--------|
| **Tipe** | IN (masuk) / OUT (keluar) |
| **Item** | Pilih barang tertentu |
| **Dari Tanggal** | Filter transaksi mulai tanggal |
| **Sampai Tanggal** | Filter transaksi sampai tanggal |

**Statistik di Atas Tabel:**
- Total kuantitas masuk & jumlah transaksi masuk
- Total kuantitas keluar & jumlah transaksi keluar

---

### 12. Tips & Praktik Terbaik

**🔴 Barang Perishable:**
- Selalu isi **tanggal kedaluwarsa** saat menambah barang
- Cek dashboard rutin — barang yang hampir expired muncul di banner merah
- Sistem **menolak** Stock Out untuk barang yang sudah expired

**🟡 Low Stock Alert:**
- Dashboard langsung memberi tahu jika stok di bawah threshold
- Gunakan tombol Stock In langsung dari dashboard untuk restock cepat
- Atur **batas minimum** yang realistis — jangan terlalu rendah

**🟢 SKU:**
- SKU otomatis dan unik — tidak perlu diisi manual
- Format: `PRS` = Perishable, `DRB` = Durable, diikuti 6 digit angka

**🔵 Transaksi:**
- Setiap perubahan stok selalu tercatat — tidak ada yang hilang
- Gunakan kolom **Catatan** untuk menulis keterangan (nomor DO, tujuan kirim, dll)

---

### Ringkasan Alur Kerja Harian

```
1. BUKA DASHBOARD
   ↓
2. CEK ALERT — Ada stok rendah / expired?
   ↓ YA                    ↓ TIDAK
3. STOCK IN / Reorder     3. Lanjut cek transaksi
   ↓                       ↓
4. CATAT TRANSAKSI        4. Filter & review
   ↓
5. UPDATE BARANG JIKA PERLU
   ↓
6. KELOLA SUPPLIER (jika ada supplier baru)
```

---

## 🔑 Akun Demo

Seeder otomatis membuat akun admin dan data demo:

### Kredensial Admin
| Field | Value |
|-------|-------|
| Nama | Admin Gudang |
| Email | **admin@inventory.local** |
| Password | **password** |

### Data Demo

**5 Supplier:**
| # | Nama | Kategori |
|---|------|----------|
| 1 | PT Sumber Pangan Nusantara | Pangan |
| 2 | CV Toserba Elektronik | Elektronik |
| 3 | UD Bahan Bangunan Jaya | Bahan Bangunan |
| 4 | PT Healthy Farm Indonesia | Pertanian/Peternakan |
| 5 | CV Alat Kantor Mandiri | Alat Kantor |

**6 Perishable Items:**
| SKU | Nama | Stok | Min | Expiry | Status |
|-----|------|------|-----|--------|--------|
| PRS000001 | Susu UHT Full Cream 1L | 5 karton | 20 | +3 hari | ⚠️ Stok Rendah + Hampir Expired |
| PRS000002 | Daging Sapi Segar | 30 kg | 15 | +2 hari | ✅ Tersedia |
| PRS000003 | Sayur Bayam Organik | 8 ikat | 10 | +1 hari | ⚠️ Stok Rendah + Hampir Expired |
| PRS000004 | Keju Cheddar Premium | 0 kg | 8 | -5 hari | ❌ Habis + Expired |
| PRS000005 | Yogurt Strawberry 200ml | 45 cup | 25 | +14 hari | ✅ Tersedia |
| PRS000006 | Roti Tawar Gandum | 2 loaf | 20 | +6 hari | ⚠️ Stok Rendah + Hampir Expired |

**8 Durable Items:**
| SKU | Nama | Stok | Min |
|-----|------|------|-----|
| DRB000001 | Laptop ASUS Vivobook 15 | 12 unit | 5 |
| DRB000002 | Semen Tiga Roda 50kg | 200 sak | 50 |
| DRB000003 | Kertas HVS A4 70gsm | 150 rim | 30 |
| DRB000004 | Monitor LG 24" IPS | 4 unit | 10 |
| DRB000005 | Besi Beton 12mm | 500 batang | 100 |
| DRB000006 | Printer Canon Pixma | 7 unit | 5 |
| DRB000007 | Baut Baja M10x50 | 5000 pcs | 500 |
| DRB000008 | Mouse Wireless Logitech | 18 unit | 10 |

---

## 🔒 Keamanan

| Aspek | Implementasi |
|-------|-------------|
| **CSRF Protection** | Semua form POST/PUT/DELETE menggunakan `@csrf` |
| **Password Hashing** | Bcrypt (12 rounds) via Eloquent `hashed` cast |
| **Session Security** | Session regeneration setelah login/logout |
| **Route Protection** | Middleware `auth` pada semua rute inventaris |
| **SQL Injection** | Eloquent ORM binding parameter otomatis |
| **XSS Prevention** | Blade `{{ }}` auto-escape output |
| **Input Validation** | Server-side validation via FormRequest/Validator |

---

## 👤 Pembuat

| | |
|---|---|
| **Nama** | Anang Darul |
| **Peran** | Fullstack Developer — Perancang Sistem, Arsitektur OOP, Backend & Frontend |
| **Dibangun dengan** | Laravel 13, PHP 8.3, Bootstrap 5.3, SQLite |

---

## 📄 Lisensi

Proyek ini bersifat open-source di bawah [MIT License](https://opensource.org/licenses/MIT).

---

<p align="center">
  <strong>Inventory & Warehouse Manager</strong><br>
  <em>Dibangun dengan Laravel 13 & PHP 8.3</em><br>
  <em>Menerapkan OOP secara penuh: Inheritance, Encapsulation, Polymorphism</em><br>
  <em>Dilengkapi algoritma validasi, state machine, dan UML diagram</em><br>
  <em>Made by Anang Darul</em>
</p>
