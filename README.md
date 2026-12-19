# Tugas 1 & 2 Pemrograman Web Service

- **Nama:** (Angga Sapto Widayani)
- **NIM:** (2201010049)

## Perhitungan Nomor Provinsi

Dua digit terakhir NIM = 49

49 mod 38 = 11

Nomor provinsi = 11 + 1 = **12 → Jawa Barat** (kode 32)

## Endpoint City

| Method | URL | Keterangan |
|---|---|---|
| GET | /api/cities | Daftar kota, paginasi 10, urut code |
| GET | /api/provinces/{province}/cities | Daftar kota di satu provinsi |
| GET | /api/cities/{city} | Detail kota beserta province |
| POST | /api/cities | Tambah kota |
| PUT/PATCH | /api/cities/{city} | Ubah kota |
| DELETE | /api/cities/{city} | Hapus kota (soft delete) |

## Endpoint District

| Method | URL | Keterangan |
|---|---|---|
| GET | /api/districts | Daftar kecamatan, paginasi 10, urut code |
| GET | /api/cities/{city}/districts | Daftar kecamatan di satu kota |
| GET | /api/districts/{district} | Detail kecamatan beserta city |
| POST | /api/districts | Tambah kecamatan |
| PUT/PATCH | /api/districts/{district} | Ubah kecamatan |
| DELETE | /api/districts/{district} | Hapus kecamatan (soft delete) |
## Tugas 3: Autentikasi JWT dan Hak Akses

### Akun uji
| Email | Password | Role |
|---|---|---|
| admin@example.com | admin123 | admin |
| operator@example.com | operator123 | operator |
| user@example.com | user123 | user |

### Tabel hak akses
| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET semua endpoint provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE /api/provinces | 401 | 403 | 403 | boleh |
| POST, PUT, PATCH, DELETE /api/cities dan /api/districts | 401 | 403 | boleh | boleh |
| POST /api/cities/{id}/restore dan /api/districts/{id}/restore | 401 | 403 | 403 | boleh |

### Contoh respons restore berhasil (200)
POST /api/cities/5/restore (token admin)

(tempel respons asli dari Postman di sini)

### Contoh respons restore ditolak (409)
POST /api/cities/6/restore (token admin, provinsi induk sudah dihapus)

{ "message": "Province is deleted." }