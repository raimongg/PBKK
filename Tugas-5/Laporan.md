# LAPORAN TUGAS: DATABASE SQL SERVER

**Nama:** Raihan Rasyid Ramadhan  
**NRP:** 5025241224  
**Pertemuan:** 6     
**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK)  
**Teknologi:** C# (.NET 8), MVVM Pattern, MySqlConnector (ADO.NET)


## 1. Deskripsi Umum

**Student Registration System** adalah aplikasi desktop berbasis **WPF C# (.NET 11)** yang terhubung dengan database **PostgreSQL 18** melalui **ADO.NET (`Npgsql`)** untuk mengelola pendaftaran dan pendataan mahasiswa (CRUD), validasi input, serta pencarian dan filter data.

### Struktur Direktori Proyek
```text
StudentRegistrationWpf/
├── StudentRegistrationWpf.csproj       # Konfigurasi proyek WPF & dependensi Npgsql
├── appsettings.json                    # Konfigurasi connection string PostgreSQL
├── App.xaml / App.xaml.cs              # Tema & resource styling global WPF
├── MainWindow.xaml / MainWindow.xaml.cs# Tampilan utama (Form, Filter, DataGrid) & logika UI
├── Models/
│   └── Student.cs                      # Model entitas Mahasiswa
├── Data/
│   ├── AppConfig.cs                    # Pembaca konfigurasi appsettings.json
│   ├── DatabaseHelper.cs               # Factory koneksi, tes koneksi & auto-init database
│   └── StudentRepository.cs            # Layer CRUD ADO.NET & generator NRP
└── Database/
    └── StudentRegistrationDb.sql       # Skrip DDL & seed data PostgreSQL 18
```

---

## 2. Tujuan

Pembuatan aplikasi **Student Registration** ini bertujuan untuk:

1. **Membangun aplikasi desktop pendaftaran mahasiswa** menggunakan WPF C# dengan antarmuka yang modern, rapi, dan mudah digunakan.
2. **Menerapkan konsep ADO.NET secara langsung** (`NpgsqlConnection`, `NpgsqlCommand`, `NpgsqlDataReader`, `NpgsqlParameter`) untuk seluruh operasi CRUD terhadap database relasional PostgreSQL.
3. **Menjaga keamanan dan integritas data** melalui *parameterized query*, validasi input di sisi antarmuka, pengecekan duplikasi NRP dan email, serta constraint `UNIQUE` dan `CHECK` di tingkat database.
4. **Mempermudah pencarian, penyaringan, dan pemantauan data mahasiswa** melalui fitur pencarian, filter jurusan/status, tombol *Muat Ulang (Refresh)*, serta ringkasan statistik mahasiswa.

---

## 3. Penjelasan Code

### 3.1 Konfigurasi Proyek & Koneksi (`StudentRegistrationWpf.csproj`, `appsettings.json`, `Data/AppConfig.cs`)

File `appsettings.json` menyimpan *connection string* agar kredensial dan alamat server PostgreSQL dapat diubah tanpa mengompilasi ulang aplikasi:

```json
{
  "ConnectionStrings": {
    "DefaultConnection": "Host=localhost;Port=5432;Database=student_registration_db;Username=postgres;Password=***;"
  }
}
```

Kelas `AppConfig` membaca file `appsettings.json` menggunakan `System.Text.Json.JsonDocument` dari direktori eksekusi (`AppContext.BaseDirectory`), lalu mengembalikan `DefaultConnection` untuk dipakai oleh `DatabaseHelper`.

---

### 3.2 Model Entitas (`Models/Student.cs`)

Kelas `Student` merepresentasikan satu baris data pada tabel `students` dan digunakan sekaligus sebagai objek *data binding* pada `DataGrid` WPF:

```csharp
public sealed class Student
{
    public int StudentId { get; set; }
    public string StudentCode { get; set; } = string.Empty; // NRP
    public string FullName { get; set; } = string.Empty;
    public string Email { get; set; } = string.Empty;
    public string? Phone { get; set; }
    public DateTime DateOfBirth { get; set; } = new(2005, 1, 1);
    public string Gender { get; set; } = "Laki-laki";
    public string Major { get; set; } = "Teknik Informatika";
    public string? Address { get; set; }
    public DateTime EnrollmentDate { get; set; } = DateTime.Today;
    public string Status { get; set; } = "Aktif";
    public DateTime CreatedAt { get; set; }
    public DateTime? UpdatedAt { get; set; }
}
```

---

### 3.3 Skema Database & Helper Koneksi (`Database/StudentRegistrationDb.sql` & `Data/DatabaseHelper.cs`)

Tabel `students` pada database `student_registration_db` memiliki struktur kolom berikut:
- `student_id` (`INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY`)
- `student_code` (`VARCHAR(20) NOT NULL UNIQUE`) — menyimpan NRP mahasiswa
- `full_name`, `email` (`UNIQUE`), `phone`, `date_of_birth`, `gender` (`CHECK`), `major`, `address`, `enrollment_date`, `status` (`CHECK`), `created_at`, `updated_at`.
- Dilengkapi 3 index (`ix_students_full_name`, `ix_students_major`, `ix_students_status`) untuk mempercepat pencarian dan filter.

Kelas `DatabaseHelper` menyediakan tiga fungsi utama:
- `CreateConnection()`: membuat objek `NpgsqlConnection` baru berdasarkan *connection string*.
- `TestConnectionAsync()`: menguji apakah koneksi ke PostgreSQL berhasil dibuka.
- `EnsureDatabaseAndTableAsync()`: terhubung ke database sistem `postgres` untuk memastikan `student_registration_db` sudah ada, kemudian membuat tabel `students`, index, dan 5 data contoh awal apabila tabel masih kosong.

---

### 3.4 Layer Akses Data ADO.NET & Generator NRP (`Data/StudentRepository.cs`)

Seluruh operasi database ditangani oleh `StudentRepository` menggunakan pola ADO.NET murni:

1. **Membaca & Memfilter Data (`GetAllAsync`)**
   Menggunakan `NpgsqlCommand` dengan parameter `@Keyword`, `@KeywordPattern`, `@Major`, dan `@Status`, serta operator `ILIKE` milik PostgreSQL untuk pencarian *case-insensitive*. Hasil pembacaan dari `NpgsqlDataReader` dipetakan ke objek `Student` melalui method `MapStudent()`.

2. **Auto-Generate NRP (`GenerateNextStudentCodeAsync`)**
   Mengambil seluruh NRP berawalan `5025241` yang sudah tersimpan di database ke dalam `HashSet<string>`, lalu menghasilkan 3 digit angka acak (`000`–`999`) hingga ditemukan NRP unik:

   ```csharp
   const string prefix = "5025241";
   // Ambil NRP eksisting berawalan "5025241" ke dalam existingCodes
   for (var attempt = 0; attempt < 100; attempt++)
   {
       var candidate = $"{prefix}{Random.Shared.Next(0, 1000):D3}";
       if (!existingCodes.Contains(candidate))
       {
           return candidate;
       }
   }
   ```

3. **Cek Duplikasi (`CheckDuplicateAsync`)**
   Mengecek apakah NRP atau Email sudah digunakan oleh mahasiswa lain (mengabaikan `student_id` saat sedang dalam mode edit).

4. **Simpan, Perbarui, dan Hapus (`InsertAsync`, `UpdateAsync`, `DeleteAsync`)**
   - `InsertAsync` mengeksekusi `INSERT INTO students ... RETURNING student_id;` dengan `ExecuteScalarAsync()` untuk langsung mendapatkan ID mahasiswa baru.
   - `UpdateAsync` memperbarui kolom data sekaligus mengisi `updated_at = (NOW() AT TIME ZONE 'utc')` dengan `ExecuteNonQueryAsync()`.
   - `DeleteAsync` menghapus baris berdasarkan `@StudentId` dengan `ExecuteNonQueryAsync()`.

---

### 3.5 Antarmuka Pengguna (`App.xaml` & `MainWindow.xaml`)

- **`App.xaml`** mendefinisikan palet warna (*slate/indigo*) dan *reusable style* untuk `CardStyle`, `ModernTextBoxStyle`, `ModernComboBoxStyle`, `ModernDatePickerStyle`, tombol (`PrimaryButtonStyle`, `SecondaryButtonStyle`, `DangerButtonStyle`), serta `ModernDataGridStyle`.
- **`MainWindow.xaml`** membagi layar menjadi 4 bagian:
  1. **Header Bar**: Judul aplikasi, indikator status koneksi PostgreSQL (*badge* hijau/merah), dan tombol **Inisialisasi / Tes DB**.
  2. **Kartu Ringkasan Statistik**: Menampilkan jumlah Total Mahasiswa, Aktif, Cuti, dan Lulus/Non-Aktif.
  3. **Konten Utama 2 Kolom**:
     - *Kolom Kiri*: Form Registrasi/Edit Mahasiswa berisi input **NRP** (beserta tombol **Auto**), Nama Lengkap, Email, No. Telepon, Tanggal Lahir, Jenis Kelamin, Jurusan, Tanggal Daftar, Status, Alamat, banner pesan validasi, serta tombol **Simpan Data**, **Reset**, dan **Hapus**.
     - *Kolom Kanan*: Kolom pencarian, filter Jurusan, filter Status, tombol **Cari** & **Muat Ulang**, serta `DataGrid` yang menampilkan kolom `NRP`, `Nama Lengkap`, `Jurusan`, `Gender`, `Email`, `Telepon`, `Tgl Daftar`, dan `Status` dengan warna *badge* dinamis (`DataTrigger`).
  4. **Footer Status Bar**: Menampilkan umpan balik dari operasi terakhir yang dijalankan.

---

### 3.6 Logika UI & Penanganan Event (`MainWindow.xaml.cs`)

- **`Window_Loaded` -> `InitializeAndLoadAsync()`**: Saat jendela terbuka, aplikasi menguji koneksi PostgreSQL, memastikan database & tabel siap, memuat data mahasiswa ke `ObservableCollection<Student>`, menghitung ringkasan statistik, serta langsung menghasilkan NRP acak pertama di kolom input.
- **`BtnSave_Click`**: Memvalidasi input melalui `TryBuildStudentFromForm()`, mengecek duplikasi NRP/Email, lalu memanggil `InsertAsync()` (mode tambah) atau `UpdateAsync()` (mode edit), serta menangani pelanggaran *unique constraint* PostgreSQL (`PostgresErrorCodes.UniqueViolation` / `23505`).
- **`StudentsDataGrid_SelectionChanged`**: Ketika pengguna mengklik baris pada tabel, seluruh detail mahasiswa otomatis dimuat ke form kiri dan mode form beralih ke **Edit ID #...**.
- **`BtnRefresh_Click`**: Mengosongkan kolom pencarian, mengembalikan filter jurusan ke `Semua Jurusan` dan status ke `Semua Status`, lalu memanggil `ExecuteRefreshAsync()` untuk memuat ulang data terbaru langsung dari PostgreSQL.
- **`BtnDelete_Click`**: Menampilkan dialog konfirmasi `MessageBox` sebelum menghapus data dari database dan memuat ulang tabel.

---

## 4. Dokumentasi

### 4.1 Tampilan Data Awal

Saat aplikasi pertama kali dijalankan, aplikasi otomatis terhubung ke PostgreSQL 18 (`student_registration_db`), indikator status di pojok kanan atas berubah menjadi **PostgreSQL Terhubung**, 5 data mahasiswa awal (`5025241104` s.d. `5025241853`) tampil pada `DataGrid`.
> **<img width="3807" height="2025" alt="image" src="https://github.com/user-attachments/assets/6d00cbe5-4802-4ee3-8534-c88cb98547f3" />
**  


---

### 4.2 Tampilan Data Setelah di-Refresh

Setelah dilakukan penambahan, perubahan, atau pencarian/filter data, pengguna dapat menekan tombol **Muat Ulang (Refresh)**. Proses ini akan mereset kolom pencarian serta dropdown filter, lalu melakukan query ulang (`SELECT`) ke database PostgreSQL melalui `StudentRepository.GetAllAsync()` sehingga seluruh data terbaru dan angka ringkasan statistik ditampilkan secara akurat.

> **<img width="3828" height="2256" alt="image" src="https://github.com/user-attachments/assets/e1fbb594-eed4-4880-b58d-1688e6c0edfe" />
**  
