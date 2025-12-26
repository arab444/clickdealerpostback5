# Setup Postback URL untuk ClickDealer

## Masalah: "This site requires Javascript to work"

Error ini terjadi karena ClickDealer mengirim HTTP request ke server, bukan membuka halaman di browser. Server harus mengembalikan response sederhana tanpa HTML/JavaScript.

## Solusi

Gunakan file `postback-simple.php` yang khusus untuk server-to-server postback.

### URL Postback yang Benar

Gunakan salah satu format URL berikut di ClickDealer dashboard:

#### Format 1: Untuk tracking Clicks
```
http://yourdomain.com/postback-simple.php?type=click&country={country}&click_id={click_id}&campaign_id={campaign_id}
```

#### Format 2: Untuk tracking Leads/Conversions
```
http://yourdomain.com/postback-simple.php?type=lead&country={country}&click_id={click_id}&campaign_id={campaign_id}&revenue={payout}
```

#### Format 3: Universal (support clicks dan leads)
```
http://yourdomain.com/postback-simple.php?type={type}&country={country}&click_id={click_id}&campaign_id={campaign_id}&revenue={payout}
```

### Parameter ClickDealer yang Didukung

File `postback-simple.php` otomatis mendeteksi parameter dari ClickDealer:

| Parameter Standar | Alternatif | Keterangan |
|------------------|------------|------------|
| `click_id` | `clickid` | ID unik per click |
| `campaign_id` | `offer_id` | ID kampanye/offer |
| `revenue` | `payout` | Komisi yang didapat |
| `country` | - | Kode negara (US, ID, dll) |
| `type` | - | click atau lead |

### Langkah-langkah Setup di ClickDealer

1. **Login ke ClickDealer Dashboard**
2. **Masuk ke Campaign/Offer Settings**
3. **Cari bagian "Postback URL" atau "Server Postback"**
4. **Paste URL postback** (gunakan format di atas)
5. **Pilih event trigger:**
   - Untuk clicks: pilih event "Click"
   - Untuk conversions: pilih event "Conversion" atau "Lead"
6. **Test postback** menggunakan tombol test di ClickDealer
7. **Verifikasi** di dashboard Anda (`index.html`)

### Troubleshooting

**Jika masih muncul error JavaScript:**
1. Pastikan menggunakan `postback-simple.php`, BUKAN `postback.php`
2. Pastikan URL tidak ada typo
3. Cek apakah domain sudah aktif (tunggu 24 jam setelah setup hosting)

**Jika data tidak masuk:**
1. Test manual dengan buka URL ini di browser:
   ```
   http://yourdomain.com/postback-simple.php?type=lead&country=US&click_id=test123&campaign_id=456&revenue=5.00
   ```
2. Seharusnya muncul text "OK"
3. Cek di dashboard apakah data masuk
4. Jika berhasil, berarti URL sudah benar

**Cek log postback:**
- File `postback-requests.log` akan mencatat semua request masuk
- Gunakan `view-logs.php` untuk melihat log dengan mudah

### Response yang Dikirim ke ClickDealer

`postback-simple.php` mengirim response text sederhana:
```
OK
```

Ini cukup untuk memberitahu ClickDealer bahwa postback berhasil diterima.

### Keuntungan postback-simple.php

- Tidak memerlukan JavaScript
- Response cepat (hanya text "OK")
- Support semua parameter ClickDealer
- Auto-detect parameter alternatif
- Logging otomatis
- File permission auto-fix

### File Permission

Pastikan file dan folder memiliki permission yang benar:
```
postback-simple.php → 644
data.json → 666 (atau 644)
folder → 755
```

Jika data tidak tersimpan, ubah permission `data.json` ke 666 dari File Manager hosting.
