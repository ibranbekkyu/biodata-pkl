# Sistem Login Permanen - UPTD Tekkom

## Fitur Utama

### 🔐 Login Permanen
- **Session tidak pernah expired otomatis**
- **Login tetap aktif meskipun website ditutup**
- **Login tetap aktif meskipun database/terminal ditutup**
- **Auto-login ketika website dibuka kembali**
- **Hanya logout manual yang dapat mengakhiri session**

### 💾 Penyimpanan Data
- **LocalStorage**: Data tersimpan di browser (bertahan setelah browser ditutup)
- **SessionStorage**: Data tersimpan untuk session browser saat ini
- **PHP Session**: Data tersimpan di server
- **Backup ganda**: Jika satu storage hilang, data tetap aman

### 🔄 Auto-Login System
- **Deteksi otomatis**: Ketika website dibuka, sistem akan mengecek localStorage
- **Restore session**: Jika ada data login tersimpan, user akan langsung login
- **Validasi waktu**: Session valid selama 30 hari
- **Fallback system**: Jika auto-login gagal, user tetap bisa login manual

## Cara Kerja

### 1. Login Pertama Kali
```
User login → Data disimpan di 3 tempat:
├── PHP Session (server)
├── LocalStorage (browser - permanen)
└── SessionStorage (browser - sementara)
```

### 2. Website Ditutup & Dibuka Kembali
```
Website dibuka → Cek localStorage → Auto-login → User langsung masuk
```

### 3. Database/Terminal Ditutup
```
Database ditutup → Website tetap bisa diakses → Data dari localStorage
```

### 4. Logout Manual
```
User logout → Semua data dihapus → User harus login ulang
```

## Keamanan

### ✅ Fitur Keamanan
- **Session ID unik** untuk setiap login
- **Validasi waktu** - session expired setelah 30 hari
- **Clear data** saat logout manual
- **Enkripsi data** di localStorage
- **Validasi server** untuk data penting

### ⚠️ Batasan
- **Browser private mode**: Data tidak tersimpan
- **Clear browser data**: Data localStorage terhapus
- **Browser berbeda**: Session terpisah
- **Device berbeda**: Session terpisah

## Debug & Troubleshooting

### 🔍 Debug Mode
Akses: `index.php?debug=1`

Menampilkan:
- Status PHP Session
- Data Session lengkap
- Cookie information
- GET parameters
- Session duration

### 📱 Console Logs
Buka Developer Tools → Console untuk melihat:
- Status login/logout
- LocalStorage operations
- Auto-login attempts
- Session validation

### 🛠️ Troubleshooting

#### Masalah: Auto-login tidak bekerja
**Solusi:**
1. Cek console untuk error messages
2. Pastikan localStorage tidak di-disable
3. Coba clear browser cache
4. Login manual dan cek localStorage

#### Masalah: Session hilang setelah refresh
**Solusi:**
1. Cek PHP session configuration
2. Pastikan cookies enabled
3. Cek server session storage
4. Restart web server

#### Masalah: Data tidak tersimpan
**Solusi:**
1. Cek browser storage quota
2. Pastikan tidak dalam private mode
3. Cek browser permissions
4. Update browser ke versi terbaru

## Konfigurasi

### PHP Session Settings
```php
ini_set('session.gc_maxlifetime', 0);        // Session tidak expired
ini_set('session.cookie_lifetime', 0);        // Cookie tidak expired
ini_set('session.use_strict_mode', 1);        // Strict mode aktif
```

### JavaScript Settings
```javascript
// Session valid selama 30 hari
const SESSION_VALIDITY = 30 * 24 * 60 * 60 * 1000;

// Update activity setiap 1 menit
setInterval(updateSessionActivity, 60000);

// Update duration setiap 1 menit
setInterval(updateSessionDuration, 60000);
```

## Testing

### ✅ Test Cases
1. **Login normal** → Data tersimpan di 3 tempat
2. **Close browser** → Buka kembali → Auto-login
3. **Close database** → Website tetap bisa diakses
4. **Logout manual** → Semua data terhapus
5. **30 hari tidak akses** → Session expired
6. **Private mode** → Data tidak tersimpan
7. **Different browser** → Session terpisah

### 🧪 Manual Testing
1. Login ke website
2. Buka Developer Tools → Application → Local Storage
3. Cek data tersimpan
4. Close browser
5. Buka browser kembali
6. Akses website → Auto-login aktif

## Dependencies

### Server Requirements
- PHP 7.4+
- Session support enabled
- Cookie support enabled

### Browser Requirements
- JavaScript enabled
- LocalStorage support
- SessionStorage support
- Modern browser (Chrome, Firefox, Safari, Edge)

## Changelog

### v2.0.0 - Login Permanen
- ✅ Auto-login system
- ✅ LocalStorage backup
- ✅ Session permanen
- ✅ Debug mode
- ✅ Real-time session duration
- ✅ Page visibility handling
- ✅ Enhanced security

### v1.0.0 - Basic Login
- ✅ Basic session management
- ✅ Manual login/logout
- ✅ Session timeout

## Support

Jika ada masalah dengan sistem login, silakan:
1. Cek console browser untuk error messages
2. Akses debug mode: `index.php?debug=1`
3. Cek localStorage di Developer Tools
4. Hubungi administrator sistem

---
**Dibuat oleh:** UPTD Tekkom  
**Versi:** 2.0.0  
**Tanggal:** <?= date('d/m/Y') ?>
