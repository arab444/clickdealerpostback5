# PANDUAN LENGKAP DEPLOY CLICKDEALER POSTBACK TRACKER

Ikuti langkah-langkah berikut dengan teliti untuk deploy dan langsung menggunakan sistem postback.

---

## PERSIAPAN

### Yang Anda Butuhkan:
1. Free hosting dengan PHP (pilih salah satu):
   - **000webhost** (Recommended) - https://www.000webhost.com
   - **InfinityFree** - https://infinityfree.net
   - **FreeHosting.com** - https://www.freehosting.com
   
2. File-file aplikasi (sudah di download dari v0)

---

## LANGKAH 1: DOWNLOAD FILE APLIKASI

### Dari v0:
1. Klik tombol **titik tiga** di pojok kanan atas chat
2. Pilih **"Download ZIP"**
3. Extract file ZIP ke komputer Anda
4. Anda akan mendapat semua file yang dibutuhkan

### File yang Harus Ada:
- index.html
- setup.php
- styles.css
- script.js
- postback.php
- get_data.php
- data.json
- test_postback.php
- README.md
- CARA-DEPLOY.md (file ini)

---

## LANGKAH 2: DAFTAR FREE HOSTING

### Contoh: Menggunakan 000webhost

1. Buka https://www.000webhost.com
2. Klik **"Free Sign Up"**
3. Isi form:
   - Email Anda
   - Password
   - Website Name (contoh: mytracker)
4. Verifikasi email
5. Login ke dashboard

### Setelah Login:
1. Klik **"Create New Website"**
2. Pilih **"Build Your Own Website"**
3. Isi:
   - Website Name: **mytracker** (atau nama lain)
   - Password untuk File Manager
4. Klik **"Create"**

**Domain Anda akan jadi:** `mytracker.000webhostapp.com`

---

## LANGKAH 3: UPLOAD FILE

### Cara 1: Via File Manager (Mudah)

1. Di dashboard 000webhost, klik **"File Manager"**
2. Login dengan password yang tadi dibuat
3. Masuk ke folder **"public_html"**
4. Klik tombol **"Upload Files"**
5. **Pilih SEMUA file** yang sudah di-extract (drag & drop atau browse)
6. Tunggu upload selesai (semua file harus ada)

### Cara 2: Via FTP (Advanced)

1. Download **FileZilla** (https://filezilla-project.org)
2. Di dashboard hosting, cari **"FTP Details"**
3. Buka FileZilla, masukkan:
   - Host: (dari FTP details)
   - Username: (dari FTP details)
   - Password: (dari FTP details)
   - Port: 21
4. Klik **"Quickconnect"**
5. Drag semua file ke folder **"public_html"**

**PENTING:** Pastikan SEMUA file ter-upload dengan benar!

---

## LANGKAH 4: JALANKAN AUTO SETUP

1. Buka browser (Chrome/Firefox)
2. Akses URL setup:
   ```
   http://mytracker.000webhostapp.com/setup.php
   ```
   (ganti "mytracker" dengan nama website Anda)

3. Setup akan otomatis:
   - Cek PHP version
   - Buat file data.json
   - Test write permission
   - Generate Postback URL

4. Jika **SEMUA HIJAU (CHECKMARK)**, berarti SUKSES!

5. **COPY** Postback URL yang muncul di halaman setup

### Jika Ada Error:
- **Red X** di "data.json writable": Lanjut ke Langkah 5
- **Red X** di PHP version: Hosting tidak support, coba hosting lain
- **Red X** lainnya: Hubungi support hosting

---

## LANGKAH 5: FIX PERMISSION (Jika Setup Gagal)

### Jika data.json tidak bisa dibuat otomatis:

1. Buka **File Manager** hosting
2. Masuk ke folder **"public_html"**
3. Cari file **"data.json"**
4. Jika **TIDAK ADA**, buat manual:
   - Klik **"New File"**
   - Nama: **data.json**
   - Isi dengan: **[]** (kurung siku kosong)
   - Save

5. Klik kanan file **data.json**
6. Pilih **"Change Permissions"** atau **"CHMOD"**
7. Set ke: **666** atau centang semua "Read" dan "Write"
8. Klik **"Change"** atau **"Save"**

9. **Refresh** halaman setup.php di browser

---

## LANGKAH 6: TEST SISTEM

### Test Otomatis:

1. Buka browser
2. Akses:
   ```
   http://mytracker.000webhostapp.com/test_postback.php
   ```

3. Anda akan lihat:
   ```
   Generated 20 test records successfully!
   
   Click URLs:
   /postback.php?type=click&country=ID...
   
   Lead URLs:
   /postback.php?type=lead&country=US...
   ```

4. Jika muncul pesan sukses, berarti **SISTEM BERJALAN!**

### Lihat Dashboard:

1. Buka:
   ```
   http://mytracker.000webhostapp.com/index.html
   ```

2. Anda akan lihat:
   - Total Clicks (ada angka)
   - Total Leads (ada angka)
   - Revenue (ada angka)
   - Data table dengan emoji bendera

3. Jika data muncul, berarti **100% BERHASIL!**

---

## LANGKAH 7: SETUP DI CLICKDEALER

Sekarang sistem sudah siap menerima postback dari ClickDealer!

### Masuk ke ClickDealer Dashboard:

1. Login ke https://clickdealer.com
2. Pilih **Campaign** yang mau di-track
3. Klik **"Edit Campaign"** atau **"Settings"**
4. Cari bagian **"Postback URL"** atau **"Tracking Pixel"**

### Setup Postback URL:

#### Untuk CLICK:
```
http://mytracker.000webhostapp.com/postback.php?type=click&country={country}&click_id={click_id}&campaign_id={campaign_id}&ip={ip}
```

#### Untuk LEAD/CONVERSION:
```
http://mytracker.000webhostapp.com/postback.php?type=lead&country={country}&click_id={click_id}&campaign_id={campaign_id}&revenue={payout}&ip={ip}
```

**GANTI** `mytracker.000webhostapp.com` dengan domain Anda!

### Parameter ClickDealer:

ClickDealer akan otomatis replace:
- `{country}` → ID, US, GB, dll (kode negara)
- `{click_id}` → ID unik setiap click
- `{campaign_id}` → ID campaign Anda
- `{payout}` → Revenue yang Anda dapat
- `{ip}` → IP address visitor

### Cara Input di ClickDealer:

1. **Postback URL untuk Click:**
   - Paste URL click di field "Click Postback URL" atau "Impression Pixel"
   
2. **Postback URL untuk Lead:**
   - Paste URL lead di field "Conversion Postback URL" atau "Conversion Pixel"

3. Klik **"Save"**

4. **Test** dengan generate test conversion di ClickDealer

---

## LANGKAH 8: MONITORING

### Buka Dashboard:
```
http://mytracker.000webhostapp.com/index.html
```

### Anda akan lihat:
- **Total Clicks** - Jumlah semua klik
- **Total Leads** - Jumlah konversi
- **Total Revenue** - Total uang yang masuk
- **Conversion Rate** - Persentase konversi

### Fitur Dashboard:
1. **Auto Refresh** - Update otomatis tiap 30 detik
2. **Filter Tanggal** - Lihat data dari tanggal ke tanggal
3. **Export CSV** - Download data untuk analisis
4. **Emoji Negara** - Lihat dari negara mana traffic-nya

---

## TROUBLESHOOTING

### Dashboard Tidak Tampil Data:

1. **Cek test_postback.php sudah dijalankan?**
   - Kalau belum, jalankan dulu untuk generate data dummy

2. **Cek browser console:**
   - Klik F12 di browser
   - Lihat tab "Console"
   - Ada error? Screenshot dan lihat pesan error

3. **Cek file data.json:**
   - Buka via File Manager
   - Isi data.json harus ada data (bukan kosong)
   - Kalau kosong, jalankan test_postback.php lagi

### ClickDealer Tidak Kirim Postback:

1. **Cek URL postback sudah benar?**
   - Copy-paste lagi, pastikan tidak ada spasi
   - Pastikan domain benar

2. **Test manual postback:**
   ```
   http://mytracker.000webhostapp.com/postback.php?type=lead&country=ID&click_id=TEST123&campaign_id=CAMP001&revenue=5.50
   ```
   - Paste URL ini di browser
   - Kalau muncul `{"status":"success"}`, berarti berhasil
   - Refresh dashboard, data harus muncul

3. **Hubungi support ClickDealer:**
   - Mungkin postback belum active di akun Anda
   - Minta enable postback feature

### Hosting Terlalu Lambat:

1. **Clear data lama:**
   - Edit data.json via File Manager
   - Hapus data lama, sisakan `[]`

2. **Upgrade hosting:**
   - Pertimbangkan paid hosting kalau traffic tinggi
   - Recommended: Hostinger, Niagahoster (murah)

### File Permission Error:

1. Cek permission semua file:
   - data.json: **666**
   - postback.php: **644**
   - get_data.php: **644**
   - Semua file lain: **644**

2. Via File Manager: klik kanan → Permissions/CHMOD

---

## MAINTENANCE

### Backup Data (Rutin Setiap Minggu):

1. Buka File Manager
2. Download file **data.json**
3. Simpan di komputer Anda dengan nama: `data-backup-YYYY-MM-DD.json`

### Clear Data Lama (Kalau Sudah Penuh):

1. Buka File Manager
2. Edit **data.json**
3. Hapus data lama
4. Atau download dulu, baru hapus isi file jadi `[]`

### Monitor Storage:

1. Cek disk usage di hosting dashboard
2. Free hosting biasanya limit 1GB
3. File data.json bisa membesar, backup dan clear berkala

---

## UPGRADE KE HTTPS (Optional tapi Recommended)

### Kenapa Perlu HTTPS?
- ClickDealer prefer HTTPS
- Lebih aman
- Data terenkripsi

### Cara Aktifkan HTTPS di 000webhost:

1. Login dashboard 000webhost
2. Pilih website Anda
3. Klik **"Settings"**
4. Scroll ke **"Force HTTPS"**
5. Toggle ON
6. Tunggu 5-10 menit
7. Akses dashboard dengan: `https://mytracker.000webhostapp.com/index.html`

8. **Update Postback URL di ClickDealer** jadi HTTPS:
   ```
   https://mytracker.000webhostapp.com/postback.php?...
   ```

---

## RINGKASAN CEPAT

1. **Download file** dari v0
2. **Daftar free hosting** (000webhost/InfinityFree)
3. **Upload semua file** ke public_html
4. **Buka setup.php** di browser
5. **Copy Postback URL** dari setup
6. **Paste ke ClickDealer** dashboard
7. **Test dengan test_postback.php**
8. **Buka index.html** untuk lihat dashboard
9. **SELESAI!** Sistem siap tracking

---

## KONTAK & SUPPORT

### Jika Masih Stuck:

1. **Screenshot** error yang muncul
2. **Screenshot** halaman setup.php
3. **Screenshot** File Manager (pastikan semua file ada)
4. Kirim ke support hosting Anda

### Resources:

- 000webhost Support: https://www.000webhost.com/forum
- InfinityFree Support: https://forum.infinityfree.net
- PHP Documentation: https://www.php.net/docs.php

---

**SELAMAT! Anda sekarang punya postback tracker sendiri yang professional!**

Simpan file CARA-DEPLOY.md ini untuk referensi di masa depan.
