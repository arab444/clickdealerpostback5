# Panduan Setup API ClickDealer

Integrasi API ClickDealer memungkinkan Anda untuk:
- Sync historical data dari dashboard ClickDealer
- Validasi data postback dengan data resmi
- Mendapatkan statistik lengkap (termasuk rejected conversions)
- Backup otomatis data dari server ClickDealer

## Langkah Setup

### 1. Dapatkan API Credentials dari ClickDealer

1. Login ke dashboard ClickDealer
2. Masuk ke **Account Settings** atau **API Access**
3. Generate atau copy **API Key** Anda
4. Catat **Affiliate ID** Anda (biasanya terlihat di dashboard)

### 2. Konfigurasi api-config.php

Buka file `api-config.php` dan isi dengan credentials Anda:

```php
<?php
return [
    'api_key' => 'YOUR_API_KEY_HERE',           // Paste API Key dari ClickDealer
    'api_url' => 'https://api.clickdealer.com/api/v1/',
    'affiliate_id' => 'YOUR_AFFILIATE_ID',      // Paste Affiliate ID Anda
    'timeout' => 30,
];
?>
```

**Contoh:**
```php
<?php
return [
    'api_key' => 'abc123xyz789',
    'api_url' => 'https://api.clickdealer.com/api/v1/',
    'affiliate_id' => '12345',
    'timeout' => 30,
];
?>
```

### 3. Test Koneksi

1. Buka website postback Anda
2. Perhatikan status API di bagian header (● API Connected)
3. Klik tombol "Sync from API" untuk test sync data
4. Klik "API Statistics" untuk melihat data dari API

### 4. Cara Menggunakan

#### A. Sync Data Manual

1. Pilih range tanggal yang ingin di-sync
2. Klik tombol **"Sync from API"**
3. Sistem akan mengambil semua conversions dari ClickDealer
4. Data baru akan otomatis ditambahkan (duplikat akan di-skip)

#### B. Lihat API Statistics

1. Klik tombol **"API Statistics"**
2. Modal akan muncul dengan data:
   - Total Clicks dari API
   - Total Conversions dari API
   - Revenue dari API
   - Conversion Rate

#### C. Filter Berdasarkan Source

Gunakan dropdown "Source" untuk filter data:
- **Semua**: Tampilkan semua data (postback + API sync)
- **Postback**: Hanya data yang masuk via postback real-time
- **API Sync**: Hanya data yang di-sync dari API

### 5. Perbedaan Data Postback vs API

| Feature | Postback | API Sync |
|---------|----------|----------|
| Timing | Real-time instant | Manual atau scheduled |
| Data Type | Clicks + Leads | Hanya Conversions (leads) |
| Historical | Tidak bisa | Bisa ambil data lama |
| Rejected | Tidak terlihat | Bisa query status |
| Dependency | ClickDealer harus kirim | Anda yang pull data |

### 6. Automasi Sync (Optional)

Untuk auto-sync setiap hari, tambahkan cron job di hosting:

```bash
# Sync setiap hari jam 2 pagi
0 2 * * * curl "https://yourdomain.com/api-sync.php?action=sync&start_date=$(date -d '1 day ago' +\%Y-\%m-\%d)&end_date=$(date +\%Y-\%m-\%d)"
```

### 7. Troubleshooting

**API Status: Not Configured**
- Pastikan api-config.php sudah diisi dengan benar
- Check API Key dan Affiliate ID tidak ada spasi atau typo

**Sync Failed: Authentication Error**
- API Key salah atau expired
- Cek kembali di dashboard ClickDealer

**Sync Failed: Timeout**
- Range tanggal terlalu besar (>30 hari)
- Coba sync dengan range lebih kecil

**Data Tidak Muncul Setelah Sync**
- Click_id mungkin sudah ada di database (duplikat)
- Cek sync-log.json untuk detail

### 8. API Endpoints yang Digunakan

System ini menggunakan endpoint ClickDealer berikut:
- `GET /api/v1/statistics` - Mendapatkan statistik aggregate
- `GET /api/v1/conversions` - Mendapatkan list conversions
- `GET /api/v1/offers` - Mendapatkan list offers (future feature)
- `GET /api/v1/conversions/validate` - Validasi conversion by click_id

### 9. Security Notes

- **JANGAN** commit file api-config.php ke public repository
- **JANGAN** share API Key ke orang lain
- Gunakan HTTPS untuk semua request
- Ganti API Key secara berkala

### 10. Fitur Lanjutan (Coming Soon)

- Auto-sync scheduled via cron
- Offer management integration
- Rejected conversions tracking
- Multi-affiliate support
- Advanced filtering by offer/campaign

---

Selamat menggunakan! Jika ada pertanyaan, refer ke dokumentasi ClickDealer API di dashboard mereka.
