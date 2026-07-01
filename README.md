# Tugas Pertemuan 13 — Auto-Generate Kode, Export Excel & Advanced Search

**Nama:** Inf-R  
**Mata Kuliah:** Pemrograman Web  

---

## 📋 Tugas

### Tugas 1: Auto-Generate Kode Anggota (30%)

**Format:** `AGT-[TAHUN]-[NOMOR_URUT]`  
**Contoh:** `AGT-2026-001`, `AGT-2026-002`

- Helper method `generateKodeAnggota()` di `AnggotaController`
- Kode di-generate otomatis saat membuka form tambah anggota
- Field kode anggota di form bersifat `readonly`
- Nomor urut berdasarkan tahun berjalan

---

### Tugas 2: Export Anggota ke Excel (40%)

**Package:** `maatwebsite/excel`  
**Route:** `GET /anggota/export`

**Install package:**
```bash
composer require maatwebsite/excel
```

**Export Class:** `app/Exports/AnggotaExport.php`
- Implements `FromCollection`, `WithHeadings`, `WithStyles`, `ShouldAutoSize`
- Header row bold dengan background hijau
- Kolom auto-size

**Kolom Excel:**
`Kode Anggota | Nama | Email | Telepon | Alamat | Tanggal Lahir | Jenis Kelamin | Pekerjaan | Status | Tanggal Daftar`

---

### Tugas 3: Advanced Search & Filter (30%)

**Route:** `GET /anggota/search`  
**Method:** `AnggotaController@search`

**Filter yang tersedia:**
- Keyword (nama, email, telepon)
- Jenis Kelamin (Laki-laki / Perempuan)
- Status (Aktif / Nonaktif)
- Pekerjaan (Mahasiswa / Pegawai / Wiraswasta)

---

## Cara Menjalankan

```bash
# 1. Install package Laravel Excel
composer require maatwebsite/excel

# 2. Jalankan server
php artisan serve
```

| URL | Keterangan |
|-----|-----------|
| `/anggota` | Daftar anggota + search + export |
| `/anggota/create` | Form tambah anggota (kode auto-generate) |
| `/anggota/export` | Download file Excel |
| `/anggota/search` | Filter anggota |

---

## Struktur File

```
├── app/
│   ├── Exports/
│   │   └── AnggotaExport.php          # Tugas 2
│   ├── Http/Controllers/
│   │   └── AnggotaController.php      # Tugas 1, 2, 3
│   └── Models/
│       └── Anggota.php
├── resources/views/anggota/
│   ├── index.blade.php                # Tugas 2 & 3 (tombol export, form search)
│   └── create.blade.php               # Tugas 1 (kode auto-generate)
└── routes/web.php
```
