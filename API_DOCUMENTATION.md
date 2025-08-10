 # API Documentation - Kantin Fintech

## Base URL
```
http://127.0.0.1:8000/api
```

## Authentication

### Register
**POST** `/register`

**Request Body:**
```json
{
    "username": "siswa123",
    "password": "password123",
    "password_confirmation": "password123",
    "nis": "12345678",
    "nama": "Nama Siswa",
    "kelas": "XII IPA 1"
}
```

**Response:**
```json
{
    "message": "Registrasi berhasil"
}
``` //Berhasil

### Login
**POST** `/login`

**Request Body:**
```json
{
    "username": "siswa123",
    "password": "password123"
}
```

**Response:**
```json
{
    "message": "Login berhasil"
}
```//Berhasil

### Logout
**POST** `/logout`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "message": "Logout berhasil"
}
``` 
<!-- Berhasil  -->

##


# Testing with Postman (Per Role)

## 1. Admin

### Create Barang
- **POST** `/api/barang`
- **Authorization:** Bearer {token}
- **Body:**

  - Gunakan **form-data**:
    - Key: `nama_barang` (Text)
    - Key: `harga` (Text, contoh: 5000.00)
    - Key: `stok` (Text, contoh: 20)
    - Key: `user_id` (Text, contoh: 2)
    - Key: `image` (File, pilih gambar)
- **Catatan:**
  - Field `harga` harus desimal, `stok` integer, `image` opsional.
  - Jalankan `php artisan storage:link` agar file bisa diakses dari public.
  <!-- Berhasil -->

### Create User
- **POST** `/api/users`
- **Body:**
    ```json
    {
      "username": "userbaru",
      "password": "password123",
      "role_id": 4
    }
    ```
- **Catatan:** role_id: 1=admin, 2=bank, 3=kantin, 4=siswa
<!-- Berhasil -->

### Create Siswa
- **POST** `/api/siswa`
- **Body:**
    ```json
    {
      "nis": "20230001",
      "nama": "Siswa Baru",
      "kelas": "XII IPA 2",
      "user_id": 5
    }
    ```
    <!-- Berhasil -->

---

## 2. Bank

### Create Topup
- **POST** `/api/topups`
- **Body:**
    ```json
    {
      "siswa_id": 2,
      "user_id": 2,
      "jumlah": 10000.00
    }
    ```
- **Catatan:** user_id = id user bank mini
<!-- Benar -->

### Create Withdrawal
- **POST** `/api/withdrawals`
- **Body:**
    ```json
    {
      "siswa_id": 2,
      "user_id": 2,
      "jumlah": 5000.00
    }
    ```
<!-- Benar -->
---

## 3. Kantin

### Create Barang
- **POST** `/api/barang`
- **Body:**
  - Gunakan **form-data**:
    - Key: `nama_barang` (Text)
    - Key: `harga` (Text, contoh: 4000.00)
    - Key: `stok` (Text, contoh: 30)
    - Key: `user_id` (Text, contoh: 3)
    - Key: `image` (File, pilih gambar)
- **Catatan:**
  - Field `harga` harus desimal, `stok` integer, `image` opsional.
  - Jalankan `php artisan storage:link` agar file bisa diakses dari public.

### Create Transaksi
- **POST** `/api/transaksi`
- **Body:**
    ```json
    {
      "siswa_id": 2,
      "total": 8000.00
    }
    ```

---

## 4. Siswa

### Update Profil Siswa
- **PUT** `/api/siswa/{id}`
- **Body:**
    ```json
    {
      "nama": "Siswa Update",
      "kelas": "XII IPA 3"
    }
    ```

### Topup Request (lihat, bukan create)
- **GET** `/api/topups`

### Lihat Wallet
- **GET** `/api/wallets/{id}`

### Lihat Transaksi
- **GET** `/api/transaksi`

### Lihat Log Transaksi
- **GET** `/api/log-transaksi`

---

# Catatan
- Semua field harus sesuai tipe data migration (harga: decimal, stok: integer, dsb).
- Untuk upload gambar, gunakan form-data dan key `image` (File).
- Jalankan `php artisan storage:link` agar file bisa diakses dari public.
- Gunakan header `Authorization: Bearer {token}` untuk endpoint yang butuh autentikasi.
- Ganti `{token}` dengan token hasil login.
- Ganti `{id}` dengan id resource yang sesuai.
- Username dan password default sesuai seeder: admin/admin123, bank/bank123, kantin/kantin123, siswa/siswa123.

## Notes
- Semua API menggunakan Laravel Sanctum untuk authentication
- Role-based access control sudah diimplementasi
- Database menggunakan MySQL dengan nama database `kantin-64`
- Semua model sudah sesuai dengan migrations
- Middleware CheckRole sudah terdaftar dan berfungsi