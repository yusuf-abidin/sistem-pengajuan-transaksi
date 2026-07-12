# Sistem Pengajuan Transaksi

## Cara Instalasi
1. Clone repository ini ke komputer anda dengan perintah
```shell
git clone https://github.com/yusuf-abidin/sistem-pengajuan-transaksi.git
```
2. Pindah ke folder sistem-pengajuan-transaksi dengan perintah:
```bash
cd sistem-pengajuan-transaksi
```

3. Install Package PHP dengan perintah:
```bash
composer install
```

4. Install dependensi frontend Perintah:
```bash
npm install
```

5. Salin file .env.example:
#### Di Windows (CMD / PowerShell):
```bash
copy .env.example .env
```

#### Di Linux / macOS / Git Bash:
```bassh
cp .env.example .env
```

6. Buka file .env dan cari bagian Database dan sesuaikan dengan MySQL lokal anda.

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda  # Sesuaikan dengan database yang Anda buat di MySQL
DB_USERNAME=root                # Username MySQL Anda
DB_PASSWORD=                    # Password MySQL Anda (kosongkan jika tidak ada)
```

7. Generate Security Key:
```bash
php artisan key:generate
```

8. Jalankan Migration & Seeder:
```bash
php artisan migrate --seed
```

9. Jalankan Aplikasi:
```bash
composer run dev
```

10. Buka browser dan kunjungi http://localhost:8000

## Struktur Database

![Database Diagram](database_design.webp)

### Relasi Database:
1. User - Role (M to 1): Setiap user terikat pada 1 role.
2. User - Payment (1 to M): Setiap user dapat melakukan banyak transaksi pembayaran.
3. User - Submission (1 to M): Setiap user (staff) dapat membuat banyak pengajuan.
4. User - Approval (1 to M): Setiap user dapat melakukan banyak approval pengajuan.
5. Submission - Submission Attachment (1 to M): Setiap pengajuan dapat melampirkan banyak file pendukung.
6. Submission - Approval (1 to M): Satu pengajuan membutuhkan beberapa tahapan persetujuan
7. Submission - Payment (1 to 1): satu pengajuan hanya boleh dibayar satu kali lunas
8. Submission - Category (M to 1): Setiap pengajuan harus dikelompokkan ke dalam satu kategori spesifik
9. Submission - Role(M to 1): Submission menyimpan role yang dapat melakukan approval.
10. Role - Approval (1 to M): Setiap approval menyimpan role yang sudah melakukan approval (historis).
11. Role - Category (1 to M): Setiap kategori bisa skip ke role tertentu.
12. Category - Budget (1 to M): Setiap kategori memiliki budget berdasarkan fiscal year.

## Akun Login:
| Role           | Email                 | Password        |
|:---------------|:----------------------|:----------------|
| **Staff**      | `staff@test.com`      | `staff123`      |
| **Supervisor** | `supervisor@test.com` | `supervisor123` |
| **Manager**    | `manager@test.com`    | `manager123`    |
| **Direktur**   | `direktur@test.com`   | `direktur123`   |
| **Finance**    | `finance@test.com`    | `finance123`    |

## Notes
Pada dokumen spesifikasi terdapat inkonsistensi antara Flowchart Approval dan bagian Workflow Approval → Rules:
1. Pada flowchart, pengajuan Non PO dengan nilai > 5 Juta diteruskan langsung ke Manager tanpa approval SPV. Sedangkan pada Rules Workflo, pada kondisi yang sama dijelaskan dengan alur Staff → SPV → Manager.
2. Pada flowchart, pengajuan Non PO dengan nilai > 10 Juta diteruskan langsung ke Direktur tanpa approval Manager. Sedangkan pada Rules Workflow, pada kondisi yang sama dijelaskan dengan alur Manager → Direktur.

Maka, developer menggunakan flowchart sebagai acuan utama.

