<?php
session_start();
$isLoggedIn = isset($_SESSION['id_user']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Sweet Bites 🍓</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Fredoka', 'Poppins', sans-serif;
      background-color: #fff0f6;
      color: #444;
    }

    header {
      background: #fff;
      padding: 15px 40px;
      border-bottom: 2px solid #ffd6e7;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 8px rgba(255, 192, 203, 0.2);
    }

    header h1 {
      font-weight: 700;
      color: #ff8fab;
    }

    nav a {
      margin-left: 20px;
      text-decoration: none;
      color: #444;
      font-weight: 500;
      transition: color 0.2s;
    }

    /* 🎀 Banner Carousel */
.banner-carousel {
  position: relative;
  width: 100%;
  overflow: hidden;
  border-bottom: 3px solid #ffd6e7;
  background: linear-gradient(to bottom, #ffe6ef, #fff0f6);
  box-shadow: 0 8px 30px rgba(255, 170, 200, 0.25);
  border-radius: 0 0 40px 40px;
}

.banner-carousel::before,
.banner-carousel::after {
  content: "";
  position: absolute;
  width: 80px;
  height: 80px;
  border-radius: 50%;
  background: radial-gradient(circle, #ffd6e7 0%, transparent 70%);
  z-index: 5;
  opacity: 0.6;
}

.banner-carousel::before {
  top: -20px;
  left: -20px;
}

.banner-carousel::after {
  bottom: -50px;
  right: -20px;
}

.banner-carousel img {
  width: 100%;
  height: 90vh;
  object-fit: cover;
  border-radius: 0 0 40px 40px;
  filter: brightness(0.97) saturate(1.05);
  transition: transform 5s ease;
}

.banner-carousel:hover img {
  transform: scale(1.03);
}

    nav a:hover {
      color: #ff8fab;
    }

    .hero {
      background: url('banner/banner-mochi.jpg') center/cover no-repeat;
      color: white;
      height: 90vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      position: relative;
    }

    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(rgba(255, 200, 220, 0.4),
          rgba(255, 170, 200, 0.3));
    }


    .hero h2,
    .hero p,
    .hero a {
      position: relative;
      z-index: 2;
    }

    .hero h2 {
      font-size: 50px;
      font-weight: bold;
      color: #fff;
      text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
    }

    .hero p {
      font-size: 18px;
      margin: 20px auto;
      max-width: 600px;
    }

    .hero a {
      background: #ffb3c6;
      padding: 12px 28px;
      border-radius: 30px;
      color: white;
      font-weight: 600;
      text-decoration: none;
      box-shadow: 0 4px 10px rgba(255, 182, 193, 0.5);
      transition: all 0.2s;
    }

    .hero a:hover {
      background: #ff8fab;
      box-shadow: 0 6px 15px rgba(255, 140, 170, 0.6);
    }

    .services {
      background: #fff;
      padding: 80px 0;
      text-align: center;
    }

    .services i {
      font-size: 40px;
      color: #ff8fab;
    }

    .services h5 {
      margin-top: 15px;
      color: #ff8fab;
      font-weight: bold;
    }

    .services p {
      color: #666;
    }

    .cta {
      padding: 80px 20px;
      text-align: center;
      background: linear-gradient(135deg, #ffd6e7, #ffb3c6);
      color: #fff;
      border-top-left-radius: 60px;
      border-top-right-radius: 60px;
    }

    .cta h2 {
      margin-bottom: 20px;
      font-weight: 700;
    }

    footer {
      background: #ffccdc;
      color: #fff;
      text-align: center;
      padding: 20px;
      margin-top: 50px;
      border-top: 2px solid #ffaec9;
    }

    footer p {
      color: #fff;
      margin: 0;
    }

    .cute-bear {
      position: absolute;
      width: 90px;
      top: 10%;
      left: 5%;
      animation: float 3s ease-in-out infinite;
    }

    .cute-bunny {
      position: absolute;
      width: 100px;
      bottom: 10%;
      right: 5%;
      animation: float 4s ease-in-out infinite;
    }

    @keyframes float {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-10px);
      }
    }

    .floating-products {
      display: flex;
      justify-content: center;
      gap: 80px;
      background: linear-gradient(to bottom, #fff0f6, #ffe6ef);
      padding: 80px 0 120px;
      position: relative;
      overflow-x: auto;
      scroll-behavior: smooth;
    }

    .product-item {
      position: relative;
      text-align: center;
      animation: floaty 4s ease-in-out infinite;
      transition: transform 0.3s ease;
    }

    .product-item img {
      width: 180px;
      cursor: pointer;
      filter: drop-shadow(0 4px 10px rgba(255, 170, 200, 0.5));
      transition: transform 0.3s ease;
    }

    .product-item:hover {
      transform: translateY(-10px);
    }

    .product-item:hover img {
      transform: scale(1.05);
    }

    .product-item::after {
      content: attr(data-text);
      position: absolute;
      bottom: 110%;
      left: 50%;
      transform: translateX(-50%) scale(0);
      background: #ffb3c6;
      color: #fff;
      font-weight: 500;
      padding: 10px 16px;
      border-radius: 25px;
      white-space: nowrap;
      box-shadow: 0 4px 10px rgba(255, 182, 193, 0.3);
      opacity: 0;
      transition: all 0.3s ease;
      pointer-events: none;
    }

    .product-item:hover::after {
      opacity: 1;
      transform: translateX(-50%) scale(1);
    }

    /* Animasi melayang lembut */
    @keyframes floaty {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-10px);
      }
    }

    /* 🌷 Testimoni Section */
.testimoni {
  background: linear-gradient(to bottom right, #fff0f6, #ffe6ef);
  padding: 100px 20px;
  text-align: center;
  border-top: 3px solid #ffd6e7;
  border-bottom: 3px solid #ffd6e7;
}

.section-title {
  font-size: 32px;
  font-weight: 700;
  color: #ff8fab;
}

.subtitle {
  color: #666;
  font-size: 16px;
  margin-bottom: 50px;
}

.testi-card {
  background: #fff;
  border-radius: 25px;
  padding: 30px 20px;
  box-shadow: 0 6px 20px rgba(255, 170, 200, 0.2);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  height: 100%;
}

.testi-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 8px 25px rgba(255, 140, 170, 0.25);
}

.testi-img {
  width: 80px;
  height: 80px;
  object-fit: cover;
  border-radius: 50%;
  border: 3px solid #ffb3c6;
  margin-bottom: 15px;
}

.testi-text {
  font-style: italic;
  color: #555;
  margin-bottom: 10px;
}

.testi-name {
  color: #ff8fab;
  font-weight: 600;
}

  </style>
</head>

<body>

  <!-- Header -->
  <header>
    <h1>Sweet Bites 🍓</h1>
    <nav>
      <a href="produk.php">Produk</a>
      <a href="../login.php">Login</a>
      <a href="../register.php">Daftar</a>
      <a href="cart.php"><i class="bi bi-cart4"></i></a>

      <?php if ($isLoggedIn): ?>
        <a href="profil.php"><i class="bi bi-person-fill"></i></a>
      <?php else: ?>
        <a href="#" onclick="showLoginAlert(); return false;"><i class="bi bi-person-fill"></i></a>
      <?php endif; ?>
    </nav>
  </header>

<div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
  <!-- Indicator -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="2"></button>
  </div>

  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="../img/banner.jpg" class="d-block w-100" alt="Banner 1">
    </div>
    <div class="carousel-item">
      <img src="../img/banner.jpg" class="d-block w-100" alt="Banner 2">
    </div>
    <div class="carousel-item">
      <img src="../img/banner.jpg" class="d-block w-100" alt="Banner 3">
    </div>
  </div>

  <!-- Control -->
  <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>



  <!-- Hero Section -->
  <section class="hero">
    <img src="../img/boneka-bear.png" class="cute-bear">
    <img src="../img/boneka-bunny.png" class="cute-bunny">
    <h2>Sweet & Yummy Time!</h2>
    <p>Crackers Cheesecuit 🍪 dan Mochi Cokelat 🍫 — manisnya bikin happy~</p>
    <a href="produk.php">Belanja Sekarang</a>
  </section>

<section class="floating-products" aria-label="Produk Animasi">
  <div class="product-item" data-href="detail_produk.php?id=3" data-text="Hai aku Mochi Chocolate 🍫~ Yuk coba aku!">
    <div class="product-hitbox">
      <img src="../img/mochi-grafik.png" alt="Mochi Cokelat">
    </div>
    <div class="bubble" role="dialog" aria-hidden="true">
      <div class="bubble-text"><strong>Mochi:</strong> <span class="msg">Hai aku Mochi Cokelat 🍫~ Yuk coba aku!</span></div>
      <a class="bubble-btn" href="detail_produk.php?id=3">Learn more</a>
    </div>
  </div>

  <div class="product-item" data-href="detail_produk.php?id=4" data-text="Halo aku Crackers Cheesecuit 🍪~ Yuk coba aku!">
    <div class="product-hitbox">
      <img src="../img/crackers-grafik.png" alt="Crackers Cheesecuit">
    </div>
    <div class="bubble" role="dialog" aria-hidden="true">
      <div class="bubble-text"><strong>Cheesecuit:</strong> <span class="msg">Halo aku Crackers Cheesecuit 🍪~ Yuk coba aku!</span></div>
      <a class="bubble-btn" href="detail_produk.php?id=4">Learn more</a>
    </div>
  </div>
</section>



  <!-- Add/update these CSS rules (merge into your <style>) -->
  <style>
    .floating-products {
      display: flex;
      justify-content: center;
      gap: 80px;
      background: linear-gradient(to bottom, #fff0f6, #ffe6ef);
      padding: 80px 12px 140px;
      position: relative;
      overflow-x: auto;
      scroll-behavior: smooth;
    }

    /* make a larger hit area so hover is easier on desktop */
    .product-item {
      position: relative;
      width: 220px;
    }

    .product-hitbox {
      display: block;
      border-radius: 16px;
      padding: 8px;
      transition: transform .28s ease;
      cursor: pointer;
      user-select: none;
      pointer-events: auto;
    }

    .product-hitbox img {
      width: 100%;
      display: block;
      filter: drop-shadow(0 6px 14px rgba(255, 170, 200, 0.45));
      transition: transform .28s ease, filter .28s ease;
      border-radius: 12px;
    }

    /* hover feel */
    .product-item:hover .product-hitbox {
      transform: translateY(-8px) scale(1.03);
    }

    .product-item:hover .product-hitbox img {
      transform: scale(1.04);
    }

    /* bubble is a real element now (clickable) */
    .bubble {
      position: absolute;
      bottom: calc(100% + 8px);
      left: 50%;
      transform: translateX(-50%) translateY(8px) scale(.96);
      background: linear-gradient(180deg, #fff 0%, #fff7fb 100%);
      color: #4a2e3a;
      padding: 10px 14px;
      border-radius: 14px;
      box-shadow: 0 10px 30px rgba(100, 40, 60, 0.12);
      min-width: 220px;
      opacity: 0;
      transition: opacity .22s ease, transform .22s cubic-bezier(.2, .9, .25, 1);
      pointer-events: none;
      /* becomes clickable when visible */
      z-index: 40;
    }

    /* small arrow */
    .bubble::after {
      content: "";
      position: absolute;
      left: 50%;
      transform: translateX(-50%) rotate(45deg);
      width: 12px;
      height: 12px;
      bottom: -6px;
      background: #fff;
      box-shadow: 0 6px 16px rgba(100, 40, 60, 0.06);
    }

    /* bubble visible state (controlled by JS) */
    .product-item.show .bubble {
      opacity: 1;
      transform: translateX(-50%) translateY(0) scale(1);
      pointer-events: auto;
    }

    /* bubble text/button styling */
    .bubble-text {
      margin-bottom: 8px;
      font-size: 14px;
      line-height: 1.2;
    }

    .bubble .msg {
      color: #5b3a44;
      font-weight: 500;
      margin-left: 6px;
      display: inline-block;
    }

    .bubble-btn {
      display: inline-block;
      background: #ff6f98;
      color: #fff;
      padding: 6px 10px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      font-size: 13px;
      box-shadow: 0 8px 18px rgba(255, 110, 150, 0.14);
    }

    /* responsive */
    @media (max-width: 900px) {
      .product-item {
        width: 180px;
      }

      .bubble {
        min-width: 180px;
      }
    }

    @media (max-width: 480px) {
      .floating-products {
        padding: 40px 12px 80px;
      }

      /* optionally hide bubbles on very small screens */
      .bubble {
        display: none;
      }
    }
  </style>


  <!-- Service Section -->
  <section class="services">
    <div class="container">
      <div class="row text-center">
        <div class="col-md-3">
          <i class="bi bi-truck"></i>
          <h5>Free Delivery</h5>
          <p>Pesananmu sampai rumah 💌</p>
        </div>
        <div class="col-md-3">
          <i class="bi bi-bag-heart"></i>
          <h5>Produk Lokal</h5>
          <p>Buatan pelaku usaha lokal 💕</p>
        </div>
        <div class="col-md-3">
          <i class="bi bi-chat-dots"></i>
          <h5>Fast Response</h5>
          <p>Kami siap bantu 24/7 💬</p>
        </div>
        <div class="col-md-3">
          <i class="bi bi-stars"></i>
          <h5>Premium Taste</h5>
          <p>Lezat dan berkualitas ⭐</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimoni Section -->
<section class="testimoni">
  <div class="container">
    <h2 class="section-title">Kata Mereka Tentang Produk Kami 💬</h2>
    <p class="subtitle">Beberapa cerita manis dari pelanggan yang udah jatuh cinta 🍓</p>

    <div class="row justify-content-center mt-4">
      <div class="col-md-3">
        <div class="testi-card">
          <p class="testi-text">“Mochinya lembuuut banget 😭💖 manisnya pas dan packaging-nya super lucu!”</p>
          <h6 class="testi-name">— Cyraa</h6>
        </div>
      </div>

      <div class="col-md-3">
        <div class="testi-card">
          <p class="testi-text">“Crackers cheesecuit-nya gurih manis 😍 cocok buat teman nugas!”</p>
          <h6 class="testi-name">— Kezhia</h6>
        </div>
      </div>

      <div class="col-md-3">
        <div class="testi-card">
          <p class="testi-text">“Beli buat hadiah, tapi malah aku makan sendiri 😆 saking enaknya!”</p>
          <h6 class="testi-name">— Farras</h6>
        </div>
      </div>
    </div>
  </div>
</section>


  <!-- CTA Section -->
  <section class="cta">
    <h2>Temukan manisnya tiap gigitan~ 🍰</h2>
    <p>Jangan lewatkan promo lucu minggu ini!</p>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Sweet Bites | Dibuat dengan 💖 dan banyak pink.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    function showLoginAlert() {
      Swal.fire({
        title: 'Akses Ditolak 😿',
        text: 'Kamu harus login dulu yaa sebelum lanjut~',
        icon: 'warning',
        confirmButtonColor: '#ff8fab',
        confirmButtonText: 'Oke deh 💕'
      });
    }
    (function() {
      const HIDE_DELAY = 600; // ms
      document.querySelectorAll('.product-item').forEach(item => {
        const hit = item.querySelector('.product-hitbox');
        const bubble = item.querySelector('.bubble');
        let hideTimer = null;

        function showBubble() {
          clearTimeout(hideTimer);
          item.classList.add('show');
          bubble.setAttribute('aria-hidden', 'false');
        }

        function scheduleHide() {
          clearTimeout(hideTimer);
          hideTimer = setTimeout(() => {
            item.classList.remove('show');
            bubble.setAttribute('aria-hidden', 'true');
          }, HIDE_DELAY);
        }

        hit.addEventListener('click', () => {
          const href = item.dataset.href;
          if (href) location.href = href;
        });
      });
    })();
  </script>
</body>

</html>