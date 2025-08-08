# 📖 Panduan Penggunaan Sistem Login Permanen

## 🎯 Fitur Utama

Sistem login permanen UPTD Tekkom memungkinkan Anda untuk:
- **Login sekali, aktif selamanya** sampai Anda logout manual
- **Website ditutup dan dibuka kembali** tanpa perlu login ulang
- **Database/terminal ditutup** tapi website tetap bisa diakses
- **Auto-login otomatis** ketika membuka website kembali

## 🚀 Cara Menggunakan

### 1. Login Pertama Kali
1. Buka website UPTD Tekkom
2. Klik tombol "Isi Biodata"
3. Isi data lengkap Anda
4. Setelah berhasil, Anda akan otomatis login
5. Data login akan tersimpan di browser Anda

### 2. Menggunakan Website Setelah Login
- **Dashboard**: Lihat data Anda dan status login
- **Absensi**: Isi absensi harian
- **Biodata**: Update data pribadi
- **Logout**: Klik tombol logout untuk keluar

### 3. Auto-Login (Website Ditutup & Dibuka Kembali)
1. Tutup browser/tab website
2. Buka browser kembali
3. Akses website UPTD Tekkom
4. **Otomatis login** tanpa perlu input data lagi

### 4. Logout Manual
1. Klik tombol "Logout" di dashboard
2. Konfirmasi logout
3. Semua data login akan dihapus
4. Anda harus login ulang untuk akses kembali

## 📱 Status Login

### ✅ Login Aktif
- Nama user ditampilkan di halaman utama
- Tombol "Isi Absensi" dan "Dashboard" tersedia
- Widget menampilkan data biodata Anda
- Session duration ditampilkan real-time

### ❌ Belum Login
- Hanya tombol "Isi Biodata" tersedia
- Widget menampilkan informasi cuaca
- Belum ada data tersimpan

## 🔧 Troubleshooting

### Masalah: Auto-login tidak bekerja
**Solusi:**
1. Pastikan browser tidak dalam mode private/incognito
2. Pastikan cookies dan JavaScript diaktifkan
3. Coba clear browser cache dan cookies
4. Login manual kembali

### Masalah: Data hilang setelah refresh
**Solusi:**
1. Cek apakah localStorage di-disable
2. Pastikan browser mendukung Web Storage
3. Update browser ke versi terbaru
4. Coba browser berbeda (Chrome, Firefox, Safari)

### Masalah: Session expired
**Solusi:**
1. Session valid selama 30 hari
2. Jika lebih dari 30 hari, login ulang
3. Data akan otomatis dihapus setelah expired

### Masalah: Website tidak bisa diakses
**Solusi:**
1. Pastikan XAMPP/server berjalan
2. Cek koneksi internet
3. Coba refresh halaman
4. Hubungi administrator jika masalah berlanjut

## 🔍 Debug Mode

Untuk melihat informasi detail sistem login:
1. Akses: `index.php?debug=1`
2. Akan menampilkan:
   - Status PHP Session
   - Data session lengkap
   - Cookie information
   - Session duration

## 📊 Informasi Session

### Status Login Permanen
- **User**: Nama user yang login
- **Login**: Waktu login terakhir
- **Durasi**: Berapa lama sudah login (real-time)
- **Session**: Status aktif (permanen)
- **Storage**: LocalStorage + Session
- **Auto-login**: Aktif (30 hari)

### Data Tersimpan
- **LocalStorage**: Data tersimpan di browser (permanen)
- **SessionStorage**: Data tersimpan untuk session browser
- **PHP Session**: Data tersimpan di server
- **Backup ganda**: Jika satu hilang, data tetap aman

## ⚠️ Batasan & Keamanan

### Batasan
- **Browser private mode**: Data tidak tersimpan
- **Clear browser data**: Data localStorage terhapus
- **Browser berbeda**: Session terpisah
- **Device berbeda**: Session terpisah
- **30 hari tidak akses**: Session expired otomatis

### Keamanan
- **Session ID unik** untuk setiap login
- **Validasi waktu** - session expired setelah 30 hari
- **Clear data** saat logout manual
- **Validasi server** untuk data penting
- **Enkripsi data** di localStorage

## 🧪 Test Sistem

Untuk menguji sistem login:
1. Akses: `test_login_system.html`
2. Test fitur-fitur:
   - LocalStorage support
   - SessionStorage support
   - Simulasi login/logout
   - Auto-login test
   - Storage information

## 📞 Bantuan

Jika mengalami masalah:

### 1. Cek Console Browser
1. Buka Developer Tools (F12)
2. Pilih tab "Console"
3. Lihat pesan error atau log

### 2. Debug Mode
1. Akses: `index.php?debug=1`
2. Lihat informasi detail sistem

### 3. Test Sistem
1. Akses: `test_login_system.html`
2. Jalankan test untuk mendiagnosis masalah

### 4. Hubungi Administrator
Jika masalah berlanjut, hubungi:
- Email: admin@uptdtekkom.com
- WhatsApp: +62 xxx-xxxx-xxxx
- Telepon: (0541) xxx-xxxx

## 📝 Tips Penggunaan

### ✅ Tips Baik
- **Gunakan browser modern** (Chrome, Firefox, Safari, Edge)
- **Aktifkan JavaScript** di browser
- **Jangan gunakan mode private** untuk login permanen
- **Logout manual** jika menggunakan komputer bersama
- **Update browser** secara berkala

### ❌ Hindari
- **Mode private/incognito** untuk login permanen
- **Clear browser data** tanpa logout
- **Gunakan browser lama** yang tidak mendukung Web Storage
- **Share komputer** tanpa logout

## 🔄 Update & Maintenance

### Update Otomatis
- Sistem akan update session activity setiap menit
- Session duration diupdate real-time
- Data backup otomatis ke localStorage

### Maintenance
- Session expired otomatis setelah 30 hari
- Data lama akan dibersihkan otomatis
- Backup data tetap aman di localStorage

---

**Dibuat oleh:** UPTD Tekkom  
**Versi:** 2.0.0  
**Tanggal Update:** <?= date('d/m/Y') ?>  
**Status:** Aktif & Berfungsi ✅
