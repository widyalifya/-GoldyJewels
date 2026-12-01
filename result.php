<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoldyJewels</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Upright:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

</head>

<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div style="width: 16.666%;">
            <a href="#" class="logo">
                <span class="gold">✨ Goldy</span><span class="white">Jewels</span>
            </a>
        </div>
        <div style="width: 66.666%;">
            <ul class="nav-links">
                <li><a href="index.php#">Home</a></li>
                <li><a href="index.php#about">About</a></li>
                <li><a href="index.php#product">Product</a></li>
                <li><a href="index.php#feedback">Contact</a></li>
                            </ul>
        </div>

        <form action="index.php#product" method="GET">
            <div class="search-box">
                <input type="text" name="search" placeholder="Cari perhiasan...">
                <button type="submit" id="searchBtn">🔍</button>
            </div>
        </form>
    </nav>

    <?php
    $products = [
        [
            "nama" => "Celestia Ring",
            "gambar" => "img/image cinP.png",
            "deskripsi" => "Cincin emas putih dengan detail zircon, sempurna untuk anniversary & momen spesial.",
            "bahan" => "Emas Putih 18K & Batu Zircon",
            "cocokUntuk" => "wanita",
            "tipe" => "cincin",
            "momen" => "anniversary",
            "harga" => 1300000
        ],

        [
            "nama" => "Luna Band",
            "gambar" => "img/image 13.png",
            "deskripsi" => "Cincin elegan dengan sentuhan emas, menghadirkan kesan klasik dan penuh makna.",
            "bahan" => "Emas Kuning 22K & Batu Mutiara Asli.",
            "cocokUntuk" => "wanita",
            "tipe" => "cincin",
            "momen" => "ulangtahun",
            "harga" => 1000000
        ],
        [
            "nama" => "Solenne Earrings",
            "gambar" => "img/image antingE.png",
            "deskripsi" => "Anting emas mawar dengan kristal lembut, ideal untuk pesta & acara resmi.",
            "bahan" => "Emas Rose 18K & Kristal Swarovski",
            "cocokUntuk" => "wanita",
            "tipe" => "anting",
            "momen" => "formal",
            "harga" => 1200000
        ],
        [
            "nama" => "Ivy Drops",
            "gambar" => "img/image antingP.png",
            "deskripsi" => "Anting perak panjang dengan aksen daun, cocok untuk acara kasual & dinner elegan.",
            "bahan" => "Perak Sterling 925 & Lapisan Rhodium",
            "cocokUntuk" => "wanita",
            "tipe" => "anting",
            "momen" => "casual",
            "harga" => 1250000
        ],
        [
            "nama" => "Liora Bracelet",
            "gambar" => "img/image gelangP.png",
            "deskripsi" => "Gelang perak sterling 925 dengan charm bunga, pas untuk kencan & semi-formal.",
            "bahan" => "Perak Sterling 925 & Ornamen Bunga Enamel",
            "cocokUntuk" => "wanita",
            "tipe" => "gelang",
            "momen" => "anniversary",
            "harga" => 1250000
        ],
        [
            "nama" => "Eterna Bangle",
            "gambar" => "img/image gelangE.png",
            "deskripsi" => "Gelang emas klasik dengan pola ukiran halus, cocok untuk pesta & acara keluarga.",
            "bahan" => "Emas Kuning 24K & Ukiran Handmade",
            "cocokUntuk" => "wanita",
            "tipe" => "gelang",
            "momen" => "ulangtahun",
            "harga" => 1000000
        ],
        [
            "nama" => "Aurora Necklace",
            "gambar" => "img/image kalungE.png",
            "deskripsi" => "Kalung emas 18K dengan zircon berkilau, cocok untuk pesta & acara formal.",
            "bahan" => "Emas 18K & Batu Zircon Premium",
            "cocokUntuk" => "wanita",
            "tipe" => "kalung",
            "momen" => "formal",
            "harga" => 2000000
        ],
        [
            "nama" => "Serenity Pendant",
            "gambar" => "img/image kalungP.png",
            "deskripsi" => "Kalung perak sterling 925 dengan liontin bunga, pas untuk acara santai & semi-formal.",
            "bahan" => "Perak Sterling 925 & Liontin Motif Bunga",
            "cocokUntuk" => "wanita",
            "tipe" => "kalung",
            "momen" => "casual",
            "harga" => 1500000
        ],
        [
            "nama" => "Lunara Bloom Necklace",
            "gambar" => "img/image 20.png",
            "deskripsi" => "Kalung elegan bermotif bunga dengan sentuhan feminin yang lembut, cocok untuk hadiah romantis.",
            "bahan" => "Perak Sterling 925",
            "cocokUntuk" => "wanita",
            "tipe" => "kalung",
            "momen" => "anniversary",
            "harga" => 2500000
        ],
        [
            "nama" => "Aurevia Classic Chain",
            "gambar" => "img/image 23.png",
            "deskripsi" => "Kalung rantai klasik dengan desain timeless yang mudah dipadukan untuk berbagai gaya.",
            "bahan" => "Emas Putih",
            "cocokUntuk" => "unisex",
            "tipe" => "kalung",
            "momen" => "ulangtahun",
            "harga" => 3200000
        ],
        [
            "nama" => "Elvienne Heart Pendant",
            "gambar" => "img/image 24.png",
            "deskripsi" => "Liontin berbentuk hati yang melambangkan cinta dan kehangatan, sempurna untuk hadiah istimewa.",
            "bahan" => "Perak & Zircon",
            "cocokUntuk" => "wanita",
            "tipe" => "kalung",
            "momen" => "ulangtahun",
            "harga" => 3200000
        ],
        [
            "nama" => "Velora Grace Ring",
            "gambar" => "img/image 15.png",
            "deskripsi" => "Cincin minimalis dengan detail halus yang mencerminkan keanggunan dan kesederhanaan.",
            "bahan" => "Perak Sterling 925",
            "cocokUntuk" => "wanita",
            "tipe" => "cincin",
            "momen" => "anniversary",
            "harga" => 2100000
        ],
        [
            "nama" => "Seraphine Glow Ring",
            "gambar" => "img/image 16.png",
            "deskripsi" => "Cincin berkilau lembut yang memberikan sentuhan elegan untuk momen spesial.",
            "bahan" => "Emas Putih & Zircon",
            "cocokUntuk" => "wanita",
            "tipe" => "cincin",
            "momen" => "formal",
            "harga" => 3500000
        ],
        [
            "nama" => "Orion Band Ring",
            "gambar" => "img/image 26.png",
            "deskripsi" => "Cincin polos maskulin dengan desain modern dan elegan.",
            "bahan" => "Titanium",
            "cocokUntuk" => "pria",
            "tipe" => "cincin",
            "momen" => "casual",
            "harga" => 1800000
        ],
        [
            "nama" => "Noctis Charm Bracelet",
            "gambar" => "img/image 22.png",
            "deskripsi" => "Gelang dengan aksen charm elegan yang memberikan kesan stylish dan modern.",
            "bahan" => "Perak Sterling 925",
            "cocokUntuk" => "wanita",
            "tipe" => "gelang",
            "momen" => "casual",
            "harga" => 1900000
        ],
        [
            "nama" => "Marvelle Luxe Bangle",
            "gambar" => "img/image 21.png",
            "deskripsi" => "Bangle mewah dengan desain tegas untuk tampilan berkelas.",
            "bahan" => "Emas Kuning",
            "cocokUntuk" => "wanita",
            "tipe" => "gelang",
            "momen" => "formal",
            "harga" => 4200000
        ],
        [
            "nama" => "Axton Steel Bracelet",
            "gambar" => "img/image 25.png",
            "deskripsi" => "Gelang baja dengan desain maskulin yang cocok untuk gaya kasual pria.",
            "bahan" => "Stainless Steel",
            "cocokUntuk" => "pria",
            "tipe" => "gelang",
            "momen" => "casual",
            "harga" => 1600000
        ],
        [
            "nama" => "Ardena Pearl Earrings",
            "gambar" => "img/image 19.png",
            "deskripsi" => "Anting mutiara dengan sentuhan klasik yang anggun dan elegan.",
            "bahan" => "Mutiara & Perak",
            "cocokUntuk" => "wanita",
            "tipe" => "anting",
            "momen" => "formal",
            "harga" => 2300000
        ],
        [
            "nama" => "Florentia Drop Earrings",
            "gambar" => "img/image 14.png",
            "deskripsi" => "Anting menjuntai bermotif floral yang menghadirkan kesan feminin dan mewah.",
            "bahan" => "Emas Putih",
            "cocokUntuk" => "wanita",
            "tipe" => "anting",
            "momen" => "anniversary",
            "harga" => 3100000
        ],
        [
            "nama" => "Caelora Minimal Stud",
            "gambar" => "img/image 18.png",
            "deskripsi" => "Anting stud minimalis yang nyaman dipakai sehari-hari.",
            "bahan" => "Perak Sterling 925",
            "cocokUntuk" => "unisex",
            "tipe" => "anting",
            "momen" => "casual",
            "harga" => 1400000
        ]
    ];


    $forWho   = $_POST['forWho']   ?? '';
    $type     = $_POST['type']     ?? '';
    $occasion = $_POST['occasion'] ?? '';
    $budget   = (int) ($_POST['budget'] ?? 0);

    $hasil = [];

    foreach ($products as $p) {

        if (
            ($forWho === '' || $p['cocokUntuk'] === $forWho) &&
            ($type === '' || $p['tipe'] === $type) &&
            ($occasion === '' || $p['momen'] === $occasion) &&
            ($budget == 0 || $p['harga'] <= $budget)
        ) {
            $hasil[] = $p;
        }
    }
    ?>

    <section class="gift-finder-cta">
        <h2>Hasil Pencarian untukmu</h2>
        <p>
        Berikut adalah hasil pencarian perhiasan yang cocok dengan pilihanmu.
        </p>
    </section>

    <div class="filter-summary-container">
        <div class="filter-summary-box">
            <div style="font-weight: bold; color:#8b6f47; margin-right:15px; font-size: 1.13em;">
                Filter yang anda pilih: 
            </div>
            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                <span style="background:#ede8d2;border-radius:7px;padding:7px 13px; color:#7A5C25;">
                    <strong>Untuk:</strong> <?= htmlspecialchars($forWho ?: 'Semua') ?>
                </span>
                <span style="background:#ede8d2;border-radius:7px;padding:7px 13px; color:#7A5C25;">
                    <strong>Tipe:</strong> <?= htmlspecialchars($type ?: 'Semua') ?>
                </span>
                <span style="background:#ede8d2;border-radius:7px;padding:7px 13px; color:#7A5C25;">
                    <strong>Momen:</strong> <?= htmlspecialchars($occasion ?: 'Semua') ?>
                </span>
                <span style="background:#ece5cb;border-radius:7px;padding:7px 13px; color:#cc9434;">
                    <strong>Budget Maks:</strong> <?= $budget ? 'Rp ' . number_format($budget, 0, ',', '.') : 'Tak Dibatasi' ?>
                </span>
            </div>
        </div>
    </div>

    <div class="result-container">
        <div class="result-product-grid">
        <?php if (count($hasil) > 0): ?>
            <?php foreach ($hasil as $p): ?>
            <div class="result-product-card">
            <img src="<?= $p['gambar'] ?>" alt="<?= $p['nama'] ?>">
            <h3><?= $p['nama'] ?></h3>
            <p class="desc"><?= $p['deskripsi'] ?></p>
            <p><strong>Bahan:</strong> <?= $p['bahan'] ?></p>
            <p><strong>Harga:</strong> Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
            <div class="btn-actions">
                <button class="btn-detail" onclick="openDetailModal('<?= $p['gambar'] ?>', '<?= $p['nama'] ?>', '<?= $p['deskripsi'] ?>', '<?= $p['bahan'] ?>')">
                Lihat Selengkapnya
                </button>
            </div>
            </div>
        <?php endforeach; ?>
        <?php else: ?>
            <p class="result-product-null">😢 Maaf, belum ada perhiasan yang cocok dengan pilihanmu.</p>
        <?php endif; ?>
        </div>
    </div>

      <div id="productModal" class="modal">
        <div class="modal-content">
          <div class="modal-header">
            <span class="close-btn" onclick="closeDetailModal()">&times;</span>
          </div>
          <img id="modalImage" src="" alt="Produk">
            <h2 id="modalName"></h2>
            <p id="modalDesc"></p>
            <p id="modalBahan"></p>
        </div>
      </div>


    <!--footer-->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-column about">
                <span style="color:#8b6f47;">✨ Goldy</span><span style="color:#d4af37;">Jewels</span>
                </h2>
                <p>Kami menyediakan perhiasan berkualitas tinggi untuk mempercantik setiap momen berharga Anda.</p>

                <div class="social-icons">
                    <a href="https://www.instagram.com/widya_a.z/"><img src="img/instagram.png" alt="Instagram"></a>
                    <a href="https://www.tiktok.com/@perhiasankita?lang=id-ID"><img src="img/tik-tok.png" alt="tik-tok"></a>
                    <a href="#"><img src="img/whatsapp.png" alt="WA"></a>
                </div>
            </div>

            <div class="footer-column">
                <h4>Explore</h4>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#product">Product</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4>About</h4>
                <p>GoldyJewels adalah toko perhiasan online terpercaya dengan desain elegan dan bahan berkualitas tinggi.</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© 2025 <span style="color:#8b6f47;">✨ Goldy</span><span style="color:#d4af37;">Jewels</span>. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>

</html>