# Panduan Setup & Fitur Payroll App

## Langkah Setup

### 1. Install Dependencies
```bash
composer install
```

### 2. Environment
```bash
copy .env.example .env
php artisan key:generate
```

### 3. Database
```bash
php artisan migrate:fresh --seed
```

### 4. Jalankan
```bash
php artisan serve
```
Buka: http://localhost:8000

---

## Fitur yang Tersedia

### 1. **Data Agent** (`/agent`)
- Tambah agent baru (nama, no. rekening)
- Edit agent (ubah nama atau no. rekening)
- Hapus agent

### 2. **Manajemen Akun** (`/account`)
- Tambah akun baru
- Edit akun
- Nonaktifkan akun (centang hilangkan di form edit)
- Hapus akun

### 3. **Manage Period** (`/period`)
- Tambah periode baru (bulan, tahun, tanggal)
- Edit periode (jika belum closed)
- Dashboard periode

### 4. **Pembagian Akun** (`/period/{id}/assignment`)
- Atur agent menggunakan akun per periode
- **Aturan:** 1 agent maksimal 2 akun, 1 akun hanya bisa dipakai 1 agent per periode
- Berlaku per periode

### 5. **Koperasi & Olahraga** (`/period/{id}/settings`)
- Atur koperasi dan olahraga per agent untuk periode tertentu
- Juga: Telat, Off, Tanpa Keterangan

### 6. **Dashboard Period** (`/period/{id}/dashboard`)
- Lihat payroll per agent
- Update Lembur, Potongan, **Denda**, **Pinjaman** (manual)
- Finalize / Reopen payroll
- Close period

---

## Upload Excel & PDF Slip

### Upload Rekapan (`/period/{id}/upload`)
- Upload file Excel (.xlsx, .xls, .csv)
- Kolom wajib: **Nama Agent**, **Nama Akun**, **Jam Kerja**, **Status**, **Total Perkalian**, **Nominal**, **Jam Terlembur**, **Nominal Terlembur**
- Nama Agent dan Nama Akun harus sama dengan data di sistem
- Data akan overwrite payroll periode tersebut

### Download Slip PDF
- **Per agent:** Klik "PDF Slip" di dashboard period
- **Semua slip:** Klik "Download Semua Slip PDF" untuk satu file PDF berisi semua slip

### Konfigurasi Slip (opsional di .env)
```
PAYROLL_COMPANY_NAME="Bantaeng Monitoring Cctv"
PAYROLL_COMPANY_ADDRESS="Jl.Lingkar Kel..."
PAYROLL_COMPANY_EMAIL="bmc0363621@gmail.com"
PAYROLL_COMPANY_PHONE="Telp (085) 398932093"
PAYROLL_SIGNATURE_NAME="Muh Azhar SH. MH."
```

---

## Alur Kerja

1. **Data Master:** Buat Agent dan Akun di halaman masing-masing
2. **Tambah Periode:** Buat periode baru di Manage Period
3. **Pembagian Akun:** Atur agent–akun untuk periode tersebut
4. **Koperasi & Olahraga:** Set nilai per agent untuk periode
5. **Generate Payroll:** Dari dashboard period (atau upload Excel nanti)
6. **Input Manual:** Denda dan Pinjaman di dashboard period
7. **Finalize & Close:** Kunci payroll dan periode

---

## Status Period
- `draft` - Baru dibuat
- `processed` - Sudah diproses payroll
- `closed` - Sudah ditutup, tidak bisa diubah
