<?php session_start(); ?>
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

    <form action="" method="GET">
      <div class="search-box">
        <input type="text" name="search" placeholder="Cari perhiasan...">
        <button type="submit" id="searchBtn">🔍</button>
      </div>
    </form>
  </nav>

  <!-- hero-section -->
  <div class="hero-section">
    <div class="hero-content">
      <h1><span class="highlight">Jewels</span> that tell your story.</h1>
      <p>Perhiasan bukan sekadar hiasan, tapi cerita indah yang berkilau dalam setiap momen.</p>
    </div>
  </div>


  <!-- my koleksi -->
  <div class="kalung-section">
    <div class="kalung-content">
      <h1><span class="gold">Goldy</span><span class="teks">Jewels</span><span class="koleksi">Favorit</span></h1>
      <img src="img/image 5.png" alt="">
      <img src="img/image 6.png" alt="">
      <img src="img/image 7.png" alt="">
      <img src="img/image 9.png" alt="">
    </div>
  </div>

  <!-- About me -->
  <section id="about" class="about-section">
    <div class="about-container">
      <!-- Kolom Kiri (Teks) -->
      <div class="about-text">
        <h2>Timeless glamour<br>meets <span>modern</span> sophistication.</h2>
        <p>
          Dengan semangat menghadirkan keanggunan abadi, kami percaya bahwa
          perhiasan bukan sekadar aksesori, melainkan bagian dari cerita hidup.
          Koleksi kami dirancang untuk memadukan kemewahan dan keindahan, agar
          selalu memberi kesan elegan di setiap momen berharga Anda.
        </p>

      </div>

      <!-- Kolom Kanan (Gambar) -->
      <div class="about-image">
        <img src="img/image 11.png" alt="GoldyJewels">
      </div>
    </div>
  </section>


  <section id="product" class="products">
    <div class="section-header">
      <p>— This Week</p>
      <h2>Popular Products</h2>
    </div>

    <div class="product-grid">

      <?php
      $products = [
        [
          "nama" => "Celestia Ring",
          "gambar" => "img/image cinP.png",
          "deskripsi" => "Cincin emas putih dengan detail zircon, sempurna untuk anniversary & momen spesial.",
          "bahan" => "Emas Putih 18K & Batu Zircon"
        ],
        [
          "nama" => "Luna Band",
          "gambar" => "img/image 13.png",
          "deskripsi" => "Cincin elegan dengan sentuhan emas, menghadirkan kesan klasik dan penuh makna.",
          "bahan" => "Emas Kuning 22K & Batu Mutiara Asli."
        ],
        [
          "nama" => "Solenne Earrings",
          "gambar" => "img/image antingE.png",
          "deskripsi" => "Anting emas mawar dengan kristal lembut, ideal untuk pesta & acara resmi.",
          "bahan" => "Emas Rose 18K & Kristal Swarovski"
        ],
        [
          "nama" => "Ivy Drops",
          "gambar" => "img/image antingP.png",
          "deskripsi" => "Anting perak panjang dengan aksen daun, cocok untuk acara kasual & dinner elegan.",
          "bahan" => "Perak Sterling 925 & Lapisan Rhodium"
        ],
        [
          "nama" => "Liora Bracelet",
          "gambar" => "img/image gelangP.png",
          "deskripsi" => "Gelang perak sterling 925 dengan charm bunga, pas untuk kencan & semi-formal.",
          "bahan" => "Perak Sterling 925 & Ornamen Bunga Enamel"
        ],
        [
          "nama" => "Eterna Bangle",
          "gambar" => "img/image gelangE.png",
          "deskripsi" => "Gelang emas klasik dengan pola ukiran halus, cocok untuk pesta & acara keluarga.",
          "bahan" => "Emas Kuning 24K & Ukiran Handmade"
        ],
        [
          "nama" => "Aurora Necklace",
          "gambar" => "img/image kalungE.png",
          "deskripsi" => "Kalung emas 18K dengan zircon berkilau, cocok untuk pesta & acara formal.",
          "bahan" => "Emas 18K & Batu Zircon Premium"
        ],
        [
          "nama" => "Serenity Pendant",
          "gambar" => "img/image kalungP.png",
          "deskripsi" => "Kalung perak sterling 925 dengan liontin bunga, pas untuk acara santai & semi-formal.",
          "bahan" => "Perak Sterling 925 & Liontin Motif Bunga"
        ],
      ];

      $keyword = isset($_REQUEST['search']) ? strtolower($_REQUEST['search']) : "";
      // Default: tampilkan semua produk
      $filtered = $products;

      // Kalau ada keyword pencarian, filter produk
      if ($keyword) {
        $filtered = [];
        foreach ($products as $p) {
          if (strpos(strtolower($p['nama']), $keyword) !== false) {
            $filtered[] = $p;
          }
        }
      }
?>

      <?php foreach ($filtered as $p): ?>
        <?php
        // Cek apakah produk ini sudah ada di wishlist
        $isActive = isset($_SESSION['wishlist']) && in_array($p['nama'], $_SESSION['wishlist']);
        ?>
        <div class="product-card">
          <img src="<?= $p['gambar'] ?>" alt="<?= $p['nama'] ?>">
          <h3><?= $p['nama'] ?></h3>
          <p class="desc"><?= $p['deskripsi'] ?></p>


          <!-- tombol harus di dalam card -->
          <div class="btn-actions">
            <button class="btn-detail" onclick="openDetailModal('<?= $p['gambar'] ?>', '<?= $p['nama'] ?>', '<?= $p['deskripsi'] ?>', '<?= $p['bahan'] ?>')">
              Lihat Selengkapnya
            </button>
            <?php if ($isActive): ?>
              <a href="?remove=<?= urlencode($p['nama']) ?>" class="btn-wishlist active">❤️</a>
            <?php else: ?>
              <a href="?wishlist=<?= urlencode($p['nama']) ?>" class="btn-wishlist">❤️</a>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>

      <!-- Konten dummy biar bisa discroll -->
      <div class="content">
      </div>

      <div id="productModal" class="modal">
        <div class="modal-content">
          <div class="modal-header">
            <span class="close-btn" onclick="closeDetailModal()">&times;</span>
          </div>
          <img id="modalImage" src="" alt="Produk">
          <h2 id="modalName"></h2>
          <p id="modalDesc"></p>
        </div>
      </div>

    </div>

    
  <section class="gift-finder-cta">
    <h2>Bingung Memilih Hadiah Perhiasan?</h2>
    <p>
      Kami membantu Anda menemukan perhiasan yang tepat berdasarkan kebutuhan dan preferensi Anda.
    </p>
    <a href="form.php" class="gift-btn">Temukan Hadiah Ideal</a>
  </section>


    <!-- <div id="contact"class="contact-us">
      <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.2256287475625!2d110.4064856747576!3d-6.982679393018171!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708b4ec52229d7%3A0xc791d6abc9236c7!2sUniversitas%20Dian%20Nuswantoro!5e0!3m2!1sid!2sid!4v1759378795945!5m2!1sid!2sid"
      width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
      referrerpolicy="no-referrer-when-downgrade"></iframe>
      <div class="contact-us-information">
        <h2 style="width: 100%;">Contact Us</h2>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iste impedit harum minus voluptate eos nobis dignissimos perferendis totam sapiente eius.</p> -->

    <div id="feedback" class="feedback-section">

      <!-- MAP -->
      <div class="feedback-map">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.2256287475625!2d110.4064856747576!3d-6.982679393018171!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708b4ec52229d7%3A0xc791d6abc9236c7!2sUniversitas%20Dian%20Nuswantoro!5e0!3m2!1sid!2sid!4v1759378795945!5m2!1sid!2sid"
          width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
      </div>

      <!-- Form Contact
        <table style="width: 100%;">
          <tr>
            <td style="padding: 12px;">
              <input type="text" name="name" id="name" style="width: 100%; height: 64px;" placeholder="First name">
            </td>
            <td style="padding: 12px;">
              <input type="email" name="email" id="email" style="width: 100%; height: 64px;" placeholder="Email address">
            </td>
          </tr>
          <tr>
            <td style="padding: 12px;" colspan="2">
              <textarea name="message" id="message" placeholder="Message" style="width: 100%; height: 64px;"></textarea>
            </td>
          </tr>
          <tr>
            <td style="padding: 12px;" colspan="2">
              <div>
                <button type="button" id="submitContact" 
                  style="cursor: pointer; width: 100%; height: 32px; border-radius: 12px; border: none; background-color: #6d5535; color: #fafafa;">
                  Send
                </button>
              </div>
            </td>
          </tr>
        </table> -->


      <!-- FEEDBACK FORM -->
      <div id="contac us" class="feedback-box">
        <h2 style="font-size: 30px;">Contac Us</h2>
        <p style="font-size: 20px;">Berikan pendapatmu tentang website dan produk perhiasan kami.</p>

        <div class="feedback-form">

          <input type="text" id="fb_name" placeholder="Nama kamu" required>

          <!-- <select id="fb_type">
            <option value="">Perhiasan favorit anda</option>
            <option value="Saran">Cincin</option>
            <option value="Kritik">Gelang</option>
            <option value="Pertanyaan">Anting</option>
            <option value="Favorit">kalung</option>
          </select> -->

          <div class="feedback-form">

          <input type="email" id="fb_email" placeholder="Email kamu" required>

          <textarea id="fb_message" placeholder="Tulis feedback kamu..." required></textarea>

          <button id="submitFeedback">Kirim</button>
        </div>
      </div>

      <!-- Modal (Popup) -->
      <div id="contactModal"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
                background:rgba(0,0,0,0.6); justify-content:center; align-items:center;">
        <div style="background:#fff; padding:20px; border-radius:12px; width:300px; text-align:center;">
          <h3>Pesan Terkirim!</h3>
          <p id="modalMessage"></p>
          <button onclick="closeModal()"
            style="margin-top:10px; padding:8px 16px; border:none; border-radius:8px; background:#6d5535; color:#fff; cursor:pointer;">
            OK
          </button>
        </div>
      </div>
    </div>
    </div>
  </section>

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



  <!-- <script>
    // Tambahkan efek background saat discroll
    const navbar = document.getElementById("navbar");
    window.addEventListener("scroll", () => {
      if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
      } else { 
        navbar.classList.remove("scrolled");
      }
    });
  </script> -->


  <script src="script.js"></script>
</body>

</html>