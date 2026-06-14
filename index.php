<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KOPI nangku</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icon -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>

    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
      font-family:'Poppins', sans-serif;
    }

    html{
    scroll-behavior:smooth;
    }

    body{
      background:#0d0b09;
      color:white;
      overflow-x:hidden;
    }

    .navbar{
      background:rgba(0,0,0,0.7);
      backdrop-filter: blur(10px);
    }

    .navbar-brand{
      font-size:28px;
      font-weight:700;
      color:#fff !important;
    }

    .nav-link{
      color:white !important;
      margin:0 10px;
      transition:0.3s;
    }

    .nav-link:hover{
      color:#d4a762 !important;
    }

    .btn-coffee{
    background:#d4a762;
    color:white;
    border:none;
    padding:12px 28px;
    border-radius:10px;
    transition:0.3s;
    box-shadow:0 10px 20px rgba(212,167,98,0.3);

    animation:pulse 2s infinite;
    }
    .btn-coffee:hover{
      background:#b98b49;
    }

    /* HERO */

    .hero{
    min-height:100vh;
    display:flex;
    align-items:center;

    position:relative;
    overflow:hidden;

    background:
    linear-gradient(rgba(0,0,0,0.7),rgba(0,0,0,0.7)),
    url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085');

    background-size:cover;
    background-position:center;
    padding-top:80px;

    animation:zoomHero 15s infinite alternate;
    }

    .hero h1{
      font-size:72px;
      font-weight:700;
      line-height:1.2;
    }

    .hero span{
      color:#d4a762;
    }

    .hero p{
      color:#ddd;
      font-size:18px;
      margin:25px 0;
      max-width:600px;
    }

    .coffee-particles{
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
}

.coffee-particles span{
    position:absolute;
    bottom:-50px;
    width:15px;
    height:15px;
    background:#d4a762;
    border-radius:50%;
    opacity:.4;
    animation:particle 10s linear infinite;
}

.coffee-particles span:nth-child(1){left:10%;}
.coffee-particles span:nth-child(2){left:30%;animation-delay:2s;}
.coffee-particles span:nth-child(3){left:50%;animation-delay:4s;}
.coffee-particles span:nth-child(4){left:70%;animation-delay:6s;}
.coffee-particles span:nth-child(5){left:90%;animation-delay:8s;}

@keyframes particle{

    from{
        transform:translateY(0);
    }

    to{
        transform:translateY(-1000px);
    }

}

}

    /* MENU */

    .section-title{
      text-align:center;
      margin-bottom:60px;
    }

    .section-title h2{
      font-size:48px;
      font-weight:700;
    }

    .section-title span{
      color:#d4a762;
    }

    .menu-section{
      padding:100px 0;
      background:#120f0c;
    }

    .coffee-card{
    background:#1b1612;
    border-radius:20px;
    overflow:hidden;
    transition:all .4s ease;
    border:1px solid rgba(255,255,255,0.05);
    height:100%;
  }

  .coffee-card:hover{
    transform:translateY(-12px);
    box-shadow:0 15px 35px rgba(212,167,98,.25);
  }

    .coffee-card img{
      width:100%;
      height:250px;
      object-fit:cover;
      transition:0.4s;
    }

  .coffee-card:hover img{
      transform:scale(1.05);
    }

    .coffee-card .content{
      padding:25px;
    }

    .coffee-card h4{
      font-size:28px;
      margin-bottom:15px;
    }

    .coffee-card p{
      color:#bbb;
      font-size:15px;
    }

    .price{
      color:#d4a762;
      font-size:24px;
      font-weight:700;
      margin-top:15px;
    }

    /* ABOUT */

    .about{
      padding:100px 0;
    }

    .about-box{
      background:#171310;
      border-radius:25px;
      overflow:hidden;
      padding:40px;
    }

    .about img{
      width:100%;
      border-radius:20px;
      height:100%;
      object-fit:cover;
    }

    .about h2{
      font-size:52px;
      font-weight:700;
      margin-bottom:20px;
    }

    .about p{
      color:#ccc;
      line-height:1.8;
    }

    .feature-box{
      margin-top:35px;
    }

    .feature{
      text-align:center;
      padding:20px;
    }

    .feature i{
      font-size:40px;
      color:#d4a762;
      margin-bottom:15px;
    }

    /* FOOTER */

    footer{
      background:#090807;
      padding:70px 0 20px;
    }

    footer h4{
      margin-bottom:25px;
    }

    footer ul{
      list-style:none;
      padding:0;
    }

    footer ul li{
      margin-bottom:10px;
      color:#bbb;
    }

    .social i{
      width:40px;
      height:40px;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      background:#1a1511;
      border-radius:50%;
      margin-right:10px;
      transition:0.3s;
    }

    .social i:hover{
      background:#d4a762;
    }

    .copyright{
      border-top:1px solid rgba(255,255,255,0.08);
      margin-top:40px;
      padding-top:20px;
      text-align:center;
      color:#aaa;
    }

    @media(max-width:768px){

      .hero h1{
        font-size:45px;
      }

      .section-title h2{
        font-size:36px;
      }

      .about h2{
        font-size:38px;
      }

    }

    #statusToko{
      color:#d4a762;
      font-size:18px;
      margin-bottom:20px;
      font-weight:bold;
}

    .wa-btn{
    position:fixed;
    bottom:20px;
    right:20px;
    width:60px;
    height:60px;
    background:#25D366;
    color:white;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
    text-decoration:none;
    z-index:999;
    box-shadow:0 5px 15px rgba(0,0,0,.3);
    transition:.3s;
}

  .wa-btn:hover{
    transform:scale(1.1);
    color:white;
}

#topBtn{
    position:fixed;
    bottom:90px;
    right:20px;
    width:50px;
    height:50px;
    border:none;
    border-radius:50%;
    background:#d4a762;
    color:white;
    font-size:20px;
    cursor:pointer;
    display:none;
    z-index:999;
    box-shadow:0 5px 15px rgba(0,0,0,.3);
    transition:.3s;
}

#topBtn:hover{
    transform:scale(1.1);
}

.gallery-img{
    width:100%;
    height:220px;
    object-fit:cover;
    border-radius:15px;
    cursor:pointer;
    transition:.4s;
}

.gallery-img:hover{
    transform:scale(1.05);
}

.modal-content{
    background:transparent;
    border:none;
}

.modal-body img{
    width:100%;
    border-radius:20px;
}



  </style>
</head>
<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">

    <a class="navbar-brand" href="#">
      <i class="bi bi-cup-hot-fill"></i> KOPI nangku
    </a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link active" href="#">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#menu">Menu</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#about">Tentang</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#contact">Kontak</a>
        </li>

      </ul>

    </div>

  </div>
</nav>

<!-- HERO -->

<section class="hero">

<div class="coffee-particles">

<span></span>
<span></span>
<span></span>
<span></span>
<span></span>

</div>

  <div class="container">

    <div class="row align-items-center">

      <div class="col-lg-6">

        <h1>
          Nikmati Secangkir
          <span>Kopi Terbaik</span>
        </h1>

       <p id="statusToko" class="fw-bold"></p>

<a href="#menu" class="btn btn-coffee">
  Lihat Menu
</a>
      </div>

    </div>

  </div>

</section>

<section class="py-5 bg-black">

<div class="container">

<div class="row text-center">

<div class="col-md-4">

<h1 class="text-warning">
500+
</h1>

<p>Pelanggan Puas</p>

</div>

<div class="col-md-4">

<h1 class="text-warning">
20+
</h1>

<p>Menu Pilihan</p>

</div>

<div class="col-md-4">

<h1 class="text-warning">
5.0 ★
</h1>

<p>Rating Pelanggan</p>

</div>

</div>

</div>

</section>

</div>

</div>

</div>

</section>

<!-- MENU -->

<section class="menu-section" id="menu">

    <div class="container">

        <div class="section-title">
            <h2>Menu <span>Favorit</span></h2>
        </div>

        <?php
        $menu = mysqli_query($conn,"SELECT * FROM menu ORDER BY id DESC");
        ?>
        <div class="row mb-5 justify-content-center">

    <div class="col-md-6">

        <input
        type="text"
        id="searchMenu"
        class="form-control form-control-lg"
        placeholder="🔍 Cari menu kopi...">

    </div>

</div>
        <div class="row g-4">

            <?php while($row = mysqli_fetch_assoc($menu)){ ?>

            <div class="col-lg-3 col-md-6 menu-item">

                <div class="coffee-card">

                    <img
                    src="uploads/<?= $row['gambar']; ?>"
                    alt="<?= $row['nama_menu']; ?>">

                    <div class="content">

                        <span class="badge bg-warning text-dark mb-2">
                        ⭐ Favorit
                        </span>

                        <h4><?= $row['nama_menu']; ?></h4>

                        <p><?= $row['deskripsi']; ?></p>

                        <div class="price">
                            Rp <?= number_format($row['harga'],0,',','.'); ?>
                        </div>
                        <a
                        href="https://wa.me/6281234567890?text=Saya%20ingin%20memesan%20<?= urlencode($row['nama_menu']) ?>"
                        target="_blank"
                        class="btn btn-success mt-3 w-100">

                        <i class="bi bi-whatsapp"></i>
                        Pesan Sekarang

                      </a>

                    </div>

                </div>

            </div>

            <?php } ?>

        </div>

    </div>

</section>

<!-- ABOUT -->

<section class="about" id="about">

  <div class="container">

    <div class="about-box"
     data-aos="zoom-in">

      <div class="row g-5 align-items-center">

        <div class="col-lg-6">

          <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24" alt="">

        </div>

        <div class="col-lg-6">

          <h2>
            Lebih dari
            Secangkir Kopi
          </h2>

          <p>
            CoffeeShop hadir untuk menghadirkan pengalaman menikmati kopi
            dengan suasana hangat, nyaman, dan penuh cerita.
          </p>

          <div class="row feature-box">

            <div class="col-md-4">

              <div class="feature">
                <i class="bi bi-cup-hot"></i>
                <h5>Kopi Premium</h5>
              </div>

            </div>

            <div class="col-md-4">

              <div class="feature">
                <i class="bi bi-award"></i>
                <h5>Barista Ahli</h5>
              </div>

            </div>

            <div class="col-md-4">

              <div class="feature">
                <i class="bi bi-heart"></i>
                <h5>Tempat Nyaman</h5>
              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

</section>
    <section class="py-5 bg-dark">

<div class="container">

<div class="section-title">
<h2>Galeri <span>KOPI nangku</span></h2>
</div>

<div class="row g-4">

<div class="col-md-3">
<img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93"
class="gallery-img"
data-bs-toggle="modal"
data-bs-target="#galleryModal"
onclick="showImage(this.src)">
</div>

<div class="col-md-3">
<img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085"
class="gallery-img"
data-bs-toggle="modal"
data-bs-target="#galleryModal"
onclick="showImage(this.src)">
</div>

<div class="col-md-3">
<img src="https://images.unsplash.com/photo-1511920170033-f8396924c348"
class="gallery-img"
data-bs-toggle="modal"
data-bs-target="#galleryModal"
onclick="showImage(this.src)">
</div>

<div class="col-md-3">
<img src="https://images.unsplash.com/photo-1445116572660-236099ec97a0"
class="gallery-img"
data-bs-toggle="modal"
data-bs-target="#galleryModal"
onclick="showImage(this.src)">
</div>

</div>

</div>

</section>

<!-- FOOTER -->

<footer id="contact">

  <div class="container">

    <div class="row g-5">

      <div class="col-lg-4">

        <h4>
          <i class="bi bi-cup-hot-fill"></i>
          KOPI nangku
        </h4>

        <p>
          Menikmati kopi terbaik dalam suasana yang nyaman dan hangat.
        </p>

        <p class="mt-3 text-secondary">
          Buka setiap hari 08:00 - 22:00
        </p>
        <div class="social mt-4">

          <i class="bi bi-facebook"></i>
          <i class="bi bi-instagram"></i>
          <i class="bi bi-twitter"></i>
          <i class="bi bi-youtube"></i>

        </div>

      </div>

      <div class="col-lg-4">

        <h4>Kontak</h4>

        <ul>
          <li>0812-3456-7890</li>
          <li>KOPI nangku@gmail.com</li>
          <li>Yogyakarta, Indonesia</li>
        </ul>

      </div>

    </div>

    <div class="copyright">
      © 2026 KOPI nangku. All Rights Reserved.
    </div>

  </div>

</footer>

<a href="https://wa.me/6281234567890"
   target="_blank"
   class="wa-btn">

   <i class="bi bi-whatsapp"></i>

</a>

<script>

// Status toko
let jam = new Date().getHours();

if(jam >= 8 && jam < 22){

    document.getElementById("statusToko").innerHTML =
    "🟢 Sedang Buka (08:00 - 22:00)";

}else{

    document.getElementById("statusToko").innerHTML =
    "🔴 Sedang Tutup";

}

// Tombol kembali ke atas
const topBtn = document.getElementById("topBtn");

if(topBtn){

    window.addEventListener("scroll", function(){

        if(window.scrollY > 300){
            topBtn.style.display = "block";
        }else{
            topBtn.style.display = "none";
        }

    });

    topBtn.addEventListener("click", function(){

        window.scrollTo({
            top:0,
            behavior:"smooth"
        });

    });

}

// Search Menu
const searchInput = document.getElementById("searchMenu");

if(searchInput){

    searchInput.addEventListener("keyup", function(){

        let keyword = this.value.toLowerCase();

        let items = document.querySelectorAll(".menu-item");

        items.forEach(function(item){

            let text = item.innerText.toLowerCase();

            if(text.includes(keyword)){
                item.style.display = "";
            }else{
                item.style.display = "none";
            }

        });

    });

}

// Galeri Zoom
function showImage(src){

    document.getElementById("modalImage").src = src;

}

</script>


</script>

<button id="topBtn">
    <i class="bi bi-arrow-up"></i>
</button>

<div class="modal fade" id="galleryModal">

<div class="modal-dialog modal-lg modal-dialog-centered">

<div class="modal-content">

<div class="modal-body">

<img id="modalImage">

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</body>
</html>