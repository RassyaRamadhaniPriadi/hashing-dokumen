# Document Integrity Checker

Sistem Verifikasi Keaslian Dokumen Menggunakan Hash SHA-256  
Dikembangkan dan dijalankan pada lingkungan **XAMPP (Localhost)**.

---

## 📌 Deskripsi Proyek
Document Integrity Checker adalah sebuah sistem berbasis web sederhana yang digunakan untuk **memeriksa keaslian dan integritas dokumen digital**.  
Sistem ini bekerja dengan membandingkan **nilai hash SHA-256** dari dokumen asli dan dokumen yang diuji.

Jika dokumen mengalami perubahan sekecil apa pun, maka nilai hash akan berbeda dan sistem akan mendeteksi bahwa dokumen **tidak asli / telah dimodifikasi**.

---

## 🎯 Tujuan
- Memahami konsep **hashing** dalam keamanan data
- Menerapkan algoritma **SHA-256** untuk verifikasi dokumen
- Membuat sistem verifikasi dokumen berbasis web di **local server**
- Menunjukkan kepemilikan dan orisinalitas sistem melalui halaman biodata pembuat

---

## 🧩 Fitur Sistem
1. **Registrasi Dokumen**
   - Mengunggah dokumen asli
   - Sistem menghasilkan dan menyimpan hash SHA-256 sebagai referensi

2. **Verifikasi Dokumen**
   - Mengunggah dokumen pembanding
   - Sistem membandingkan hash dokumen dengan hash asli
   - Menampilkan hasil:
     - ✅ Dokumen ASLI
     - ❌ Dokumen TELAH DIUBAH

3. **Halaman Biodata Pembuat**
   - Menampilkan identitas pembuat sistem
   - Berfungsi sebagai validasi bahwa sistem dibuat secara personal

---

## 🛠️ Teknologi yang Digunakan
- **PHP** (Backend)
- **HTML & CSS** (Frontend)
- **Hash SHA-256**
- **XAMPP** (Apache Server)
- **GitHub** (Version Control)

---

## 📂 Struktur Folder

hashing-dokumen/
│
├── index.php # Halaman utama sistem
├── biodata.php # Halaman biodata pembuat sistem
├── profile.jpg # Foto pembuat sistem
│
└── storage/
├── biodata.json # Penyimpanan data biodata
└── original_hash.txt # Penyimpanan hash dokumen asli

---

## 🚀 Cara Menjalankan Sistem
1. Pastikan **XAMPP** sudah terinstal
2. Jalankan **Apache**
3. Simpan folder proyek di: xampp/htdocs/hashing-dokumen
4. Buka browser dan akses: http://localhost/hashing-dokumen/

---

## 👤 Identitas Pembuat
- **Nama**: Rassya Ramadhani Priadi  
- **NIM**: 20230040142  
- **Program Studi**: Teknik Informatika  
- **Universitas**: Universitas Nusa Putra  
- **Semester**: 5  

---

## 📚 Catatan Akademik
Sistem ini dibuat untuk memenuhi tugas perkuliahan dan dikembangkan secara mandiri menggunakan konsep keamanan data (hashing).  
Seluruh proses dijalankan secara **local (localhost)** sesuai dengan instruksi tugas.

---

© 2025 – Rassya Ramadhani Priadi



