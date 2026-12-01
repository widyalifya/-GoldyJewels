# ✨ GoldyJewels

**GoldyJewels** adalah website katalog perhiasan dengan tampilan elegan bernuansa emas. Pengunjung dapat melihat koleksi cincin, kalung, gelang, dan anting, mencari produk, menyimpan favorit, serta menemukan hadiah perhiasan yang cocok lewat fitur **Gift Finder**.

> *"Jewels that tell your story."* — Perhiasan bukan sekadar hiasan, tapi cerita indah yang berkilau dalam setiap momen.

---

## 📸 Tampilan

<!-- Simpan screenshot di folder img/, lalu sesuaikan nama filenya -->
| Halaman Utama | Popular Products |
|---|---|
| ![Home](img/screenshot-home.png) | ![Products](img/screenshot-products.png) |

---

## 🚀 Fitur

### Halaman Utama (`index.php`)
- **Navbar** dengan menu Home, About, Product, Contact Us, dan efek perubahan tampilan saat halaman di-scroll
- **Pencarian produk** berdasarkan nama perhiasan
- **Hero section** dengan tagline utama
- **GoldyJewels Favorit** — galeri foto perhiasan pilihan
- **About** — penjelasan singkat tentang brand
- **Popular Products** — kartu produk dengan gambar, nama, dan deskripsi
- **Modal detail produk** (nama, deskripsi, dan bahan) lewat tombol *Lihat Selengkapnya*
- **Wishlist** ❤️ — tambah/hapus produk favorit menggunakan PHP session
- **Contact Us / Feedback** — form nama, email, dan pesan dengan validasi JavaScript dan popup konfirmasi
- **Peta lokasi** (Google Maps embed)
- **Footer** dengan tautan media sosial

### Gift Finder (`form.php` → `result.php`)
- Form rekomendasi hadiah berdasarkan:
  - **Untuk siapa** (wanita / pria / unisex)
  - **Jenis perhiasan** (cincin / kalung / gelang / anting), lengkap dengan rentang harga dan jumlah produk yang dihitung otomatis
  - **Momen** (anniversary / ulang tahun / acara formal / sehari-hari)
  - **Budget maksimal** (Rp)
- Halaman hasil menampilkan ringkasan filter, daftar produk yang cocok (beserta bahan dan harga), dan pesan khusus jika tidak ada produk yang sesuai

---

## 🛍️ Koleksi Produk

Data produk disimpan dalam array PHP. Halaman utama menampilkan 8 produk populer, sedangkan Gift Finder memakai **20 produk** dengan atribut tambahan (cocok untuk, tipe, momen, dan harga).

| Produk | Tipe |
|---|---|
| Celestia Ring, Luna Band, Velora Grace Ring, Seraphine Glow Ring, Orion Band Ring | Cincin |
| Aurora Necklace, Serenity Pendant, Lunara Bloom Necklace, Aurevia Classic Chain, Elvienne Heart Pendant | Kalung |
| Liora Bracelet, Eterna Bangle, Noctis Charm Bracelet, Marvelle Luxe Bangle, Axton Steel Bracelet | Gelang |
| Solenne Earrings, Ivy Drops, Ardena Pearl Earrings, Florentia Drop Earrings, Caelora Minimal Stud | Anting |

---

## 🛠️ Teknologi yang Digunakan

- **HTML5** — struktur halaman
- **CSS3** — styling dan layout
- **JavaScript** — efek navbar, validasi form feedback, dan modal
- **PHP** — data produk, pencarian, wishlist (session), dan pemrosesan Gift Finder
- **Google Fonts** — Cormorant Upright & Playfair Display

---

## 📁 Struktur Folder

```
GoldyJewels/
├── img/          # Gambar produk, banner, dan ikon media sosial
├── index.php     # Halaman utama
├── form.php      # Halaman Gift Finder (form rekomendasi)
├── result.php    # Halaman hasil rekomendasi
├── script.js     # Navbar scroll, validasi feedback, modal detail produk
├── style.css     # Stylesheet utama
└── README.md     # Dokumentasi proyek
```

---

## ⚙️ Cara Menjalankan

Karena menggunakan PHP, proyek ini perlu dijalankan lewat web server lokal seperti **XAMPP**.

1. Install [XAMPP](https://www.apachefriends.org/) jika belum punya.
2. Download atau clone repositori ini:
   ```
   git clone https://github.com/USERNAME/GoldyJewels.git
   ```
3. Salin folder `GoldyJewels` ke dalam folder `htdocs`
   (contoh: `C:\xampp\htdocs\GoldyJewels`).
4. Jalankan **Apache** lewat XAMPP Control Panel.
5. Buka browser dan akses:
   ```
   http://localhost/GoldyJewels/
   ```

---

## 📝 Catatan

- Form Contact Us hanya memvalidasi dan menampilkan popup di sisi browser; data feedback **belum disimpan** ke database.
- Wishlist disimpan di PHP session, sehingga hilang saat sesi browser berakhir.
- Pencarian di halaman utama hanya mencocokkan **nama produk**.

---

## 👤 Author

- **Nama:** *(isi nama kamu)*
- **Kampus:** Universitas Dian Nuswantoro *(sesuaikan jika berbeda)*
- **GitHub:** *(isi link GitHub kamu)*
- **LinkedIn / Email:** *(isi kontak kamu)*

---

## 📄 Lisensi

Proyek ini dibuat sebagai bagian dari **portofolio pribadi**. Seluruh desain dan kode merupakan hasil karya penulis. Gambar produk hanya digunakan sebagai contoh tampilan dan bukan untuk keperluan komersial.
