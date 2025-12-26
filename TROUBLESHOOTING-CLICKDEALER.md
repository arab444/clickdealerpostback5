# Troubleshooting - ClickDealer Postback Tidak Masuk

## Langkah Debugging

### 1. Test dengan Debug Tool

Gunakan file debug khusus untuk menangkap request dari ClickDealer:

**URL Debug:**
```
http://domain-anda.com/debug-postback.php
```

**Cara Pakai:**
1. Buka `debug-postback.php` di browser
2. Copy URL yang ditampilkan
3. Paste URL tersebut ke ClickDealer sebagai Postback URL
4. Test postback dari ClickDealer dashboard
5. Refresh `debug-postback.php` untuk lihat apakah request masuk
6. Lihat parameter apa saja yang dikirim ClickDealer

### 2. Kemungkinan Penyebab & Solusi

#### A. URL Postback Salah

**Gejala:** Tidak ada request yang masuk sama sekali di debug-postback.php

**Solusi:**
- Pastikan URL postback benar: `http://domain-anda.com/postback.php`
- Jangan ada spasi atau karakter aneh
- Pastikan domain sudah aktif dan bisa diakses dari internet
- Test buka URL postback manual di browser, harus muncul response JSON

**Format URL yang Benar untuk ClickDealer:**
```
http://domain-anda.com/postback.php?type=lead&country={country}&click_id={click_id}&campaign_id={campaign_id}&revenue={payout}
```

#### B. Parameter Macro Tidak Sesuai

**Gejala:** Request masuk tapi data kosong atau tidak lengkap

**Solusi:**
ClickDealer menggunakan macro khusus. Pastikan menggunakan format yang benar:

**Macro ClickDealer yang Benar:**
- `{country}` - Kode negara (ID, US, dll)
- `{click_id}` - ID unik untuk setiap klik
- `{campaign_id}` - ID campaign
- `{payout}` - Revenue/komisi
- `{status}` - Status konversi (approved, pending, dll)

**URL Lengkap:**
```
http://domain-anda.com/postback.php?type=lead&country={country}&click_id={click_id}&campaign_id={campaign_id}&revenue={payout}
```

#### C. Firewall Hosting Memblokir

**Gejala:** Test manual berhasil, tapi dari ClickDealer tidak masuk

**Solusi:**
- Beberapa free hosting memblokir external requests
- Coba hosting lain yang lebih permisif (InfinityFree biasanya OK)
- Whitelist IP ClickDealer di hosting control panel jika ada opsi

#### D. HTTPS vs HTTP Issue

**Gejala:** ClickDealer require HTTPS tapi hosting pakai HTTP

**Solusi:**
- Aktifkan SSL/HTTPS di hosting (biasanya gratis dengan Cloudflare)
- Atau gunakan hosting yang sudah include SSL gratis
- InfinityFree dan 000webhost menyediakan SSL gratis

#### E. File Permission

**Gejala:** Request masuk tapi data tidak tersimpan

**Solusi:**
```
1. Login ke File Manager hosting
2. Klik kanan file data.json
3. Set permission ke 666 atau 644
4. Pastikan folder juga writable (755)
```

#### F. Rate Limiting

**Gejala:** Beberapa postback masuk, tapi banyak yang hilang

**Solusi:**
- Free hosting sering ada rate limit
- Upgrade ke paid hosting jika traffic tinggi
- Atau gunakan database MySQL untuk performa lebih baik

### 3. Cek Log File

Buka file ini untuk lihat log detail:
- `postback-requests.log` - Log semua request yang masuk ke postback.php
- `postback-debug.log` - Log detail dari debug-postback.php

### 4. Test Manual dari ClickDealer

**Langkah Test di ClickDealer Dashboard:**

1. Login ke ClickDealer
2. Masuk ke Campaign yang ingin ditrack
3. Klik tab "Postback" atau "S2S Tracking"
4. Masukkan URL postback Anda
5. Klik tombol "Test Postback" (biasanya ada icon test/send)
6. Refresh dashboard Anda untuk lihat apakah data masuk

**Jika test berhasil:**
- Data akan muncul di dashboard
- Berarti setup sudah benar

**Jika test gagal:**
- Cek di `debug-postback.php` apakah request masuk
- Lihat error message
- Periksa log file

### 5. Verifikasi Format Macro

Setiap affiliate network punya macro berbeda. Untuk ClickDealer:

**Format Standar:**
```
?type=lead&country={country}&click_id={click_id}&campaign_id={campaign_id}&revenue={payout}
```

**Alternatif jika pakai tracking ID lain:**
```
?type=lead&country={country}&click_id={transaction_id}&campaign_id={offer_id}&revenue={payout}
```

**Untuk tracking Click:**
```
?type=click&country={country}&click_id={click_id}&campaign_id={campaign_id}
```

### 6. Kontak Support ClickDealer

Jika semua cara di atas gagal, hubungi Account Manager ClickDealer Anda dan tanyakan:
- Format postback URL yang benar
- Macro yang harus digunakan
- IP whitelist jika diperlukan
- Apakah ada requirement khusus untuk postback

### 7. Quick Check List

- [ ] URL postback benar dan bisa diakses
- [ ] File data.json ada dan writable (permission 644)
- [ ] Macro ClickDealer sesuai format
- [ ] Hosting tidak memblokir external requests
- [ ] SSL/HTTPS aktif jika required
- [ ] Test manual dari ClickDealer dashboard
- [ ] Cek file log untuk error
- [ ] Debug mode aktif di postback.php

### 8. Monitoring Real-Time

Untuk monitoring real-time saat test:
1. Buka `debug-postback.php` di satu tab browser
2. Set auto-refresh setiap 5 detik
3. Trigger test dari ClickDealer
4. Lihat apakah request masuk

## Butuh Bantuan?

Jika masih ada masalah, kirim screenshot dari:
1. URL postback di ClickDealer dashboard
2. Output dari `debug-postback.php`
3. Isi file `postback-requests.log`
4. Error message yang muncul
