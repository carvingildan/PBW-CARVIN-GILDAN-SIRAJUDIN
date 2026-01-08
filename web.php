<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Iklan Film Cars</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root{
      --bg-light:#f8f9fa;
      --bg-dark:#121212;
      --text-light:#000;
      --text-dark:#f1f1f1;
    }
    body{
      background:var(--bg-light);
      color:var(--text-light);
      transition:.4s;
    }
    body.dark-mode{
      background:var(--bg-dark);
      color:var(--text-dark);
    }
    section{
      background:rgba(255,255,255,.95);
      padding:25px;
      border-radius:15px;
      margin-bottom:40px;
    }
    body.dark-mode section{
      background:rgba(30,30,30,.95);
    }
    .toggle-btn{cursor:pointer;font-size:1.4rem}
  </style>
</head>

<body>

<header class="bg-warning py-3 shadow-sm">
  <div class="container text-center">
    <h1 class="text-danger fw-bold">🚗 CARS</h1>
    <p class="fst-italic mb-0">Petualangan balap, persahabatan, dan hati yang besar.</p>
  </div>
</header>

<nav class="navbar navbar-expand-lg navbar-dark bg-danger sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">CARS</a>

    <span class="toggle-btn text-white ms-auto me-3" onclick="toggleMode()">
      <span id="modeIcon">🌙</span>
    </span>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#article">Article</a></li>
        <li class="nav-item"><a class="nav-link" href="#trailer">Trailer</a></li>
        <li class="nav-item"><a class="nav-link" href="#reviews">Ulasan</a></li>
        <li class="nav-item"><a class="nav-link" href="#gallery">Galeri</a></li>
        <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
        <li class="nav-item"><a class="nav-link" href="#aboutme">About Me</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="container my-5">
  <div class="row align-items-center">
    <div class="col-md-5 text-center mb-3">
      <img src="https://i.pinimg.com/736x/a3/11/05/a311054aecd45f3cf6bb6af9308a2b54.jpg"
        class="img-fluid rounded border border-danger border-4 shadow">
    </div>
    <div class="col-md-7">
      <h2 class="text-danger">Siap untuk balapan yang menyentuh hati?</h2>
      <p>Film animasi Disney Pixar <b>Cars</b> mengajarkan arti persahabatan sejati.</p>
      <table class="table table-bordered border-danger bg-white w-75">
        <tr><td><b>Genre</b></td><td>Animasi / Keluarga</td></tr>
        <tr><td><b>Durasi</b></td><td>117 Menit</td></tr>
        <tr><td><b>Sutradara</b></td><td>John Lasseter</td></tr>
      </table>
    </div>
  </div>
</section>

<section id="about" class="container">
  <h2 class="text-danger">Tentang Film</h2>
  <p>Cars mengajarkan bahwa kemenangan sejati bukan hanya tentang kecepatan.</p>
</section>

<!-- ARTICLE -->
<section id="article" class="container">
  <h2 class="text-danger text-center mb-4">Artikel Film Cars</h2>
  <div class="row g-4">

  <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql); 

        while ($row = $hasil->fetch_assoc()){
 
        ?>
                <!-- Card 1 -->
                <div class="col">
                    <div class="card h-100">
                        <img src="img/<?= $row["gambar"]?>" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title"><?= $row["judul"]?></h5>
                            <p class="card-text">
                                <?= $row["isi"]?>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">
                                <?= $row["tanggal"]?>
                            </small>
                        </div>
                    </div>
                </div>
                <?php
                }
                ?>

    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="https://lumiere-a.akamaihd.net/v1/images/p_cars_19643_4405006d.jpeg" class="card-img-top">
        <div class="card-body">
          <h5>Awal Perjalanan Lightning McQueen</h5>
          <p>Kisah mobil balap muda yang belajar arti kebersamaan.</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="https://upload.wikimedia.org/wikipedia/id/7/7f/Cars_2_Poster.jpg" class="card-img-top">
        <div class="card-body">
          <h5>Petualangan Global Cars 2</h5>
          <p>Balapan internasional penuh aksi dan misteri.</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <img src="https://lumiere-a.akamaihd.net/v1/images/p_cars3_19643_3ab8aca1.jpeg" class="card-img-top">
        <div class="card-body">
          <h5>Cars 3 & Regenerasi</h5>
          <p>Tentang perubahan dan menerima peran baru.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card h-100 shadow-sm">
        <img src="https://cdn11.bigcommerce.com/s-5ylnei6or5/products/528/images/1025/1753_Mater_CarsRefresh_46__37747.1514658593.500.750.jpg" class="card-img-top">
        <div class="card-body">
          <h5>Mater: Sahabat Sejati</h5>
          <p>Karakter lucu yang penuh ketulusan.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card h-100 shadow-sm">
        <img src="https://static.wikia.nocookie.net/disney/images/2/24/Siapkan_dirimu.png" class="card-img-top">
        <div class="card-body">
          <h5>Finn McMissile</h5>
          <p>Elemen agen rahasia yang unik di dunia Cars.</p>
        </div>
      </div>
    </div>

  </div>
</section>

<section id="schedule" class="container">
  <h2 class="text-danger text-center mb-4">Schedule</h2>
  <div class="row g-4 text-center">
    <div class="col-md-3">📖 Membaca</div>
    <div class="col-md-3">✍️ Menulis</div>
    <div class="col-md-3">🎬 Movie</div>
    <div class="col-md-3">🚴 Olahraga</div>
  </div>
</section>

<section id="aboutme" class="container">
  <h2 class="text-danger text-center">Tentang Saya</h2>
  <p class="text-center">
    Saya <b>Carvin Gildan Sirajudin</b>, mahasiswa UDINUS yang menyukai film Cars sejak kecil.
  </p>
</section>

<section id="trailer" class="container">
  <h2 class="text-danger">Trailer</h2>
  <a href="https://www.youtube.com/results?search_query=cars+official+trailer" target="_blank">
    Tonton Trailer Resmi
  </a>
</section>

<section id="reviews" class="container">
  <h2 class="text-danger">Ulasan</h2>
  <ul>
    <li>Visual memukau</li>
    <li>Pesan moral kuat</li>
    <li>Karakter ikonik</li>
  </ul>
</section>

<section id="gallery" class="container text-center">
  <h2 class="text-danger mb-4">Galeri</h2>
  <div class="row g-4">
    <div class="col-md-4"><img src="https://lumiere-a.akamaihd.net/v1/images/p_cars3_19643_3ab8aca1.jpeg" class="img-fluid rounded shadow"></div>
    <div class="col-md-4"><img src="https://cdn11.bigcommerce.com/s-5ylnei6or5/products/528/images/1025/1753_Mater_CarsRefresh_46__37747.1514658593.500.750.jpg" class="img-fluid rounded shadow"></div>
    <div class="col-md-4"><img src="https://upload.wikimedia.org/wikipedia/id/7/7f/Cars_2_Poster.jpg" class="img-fluid rounded shadow"></div>
  </div>
</section>

<footer class="bg-warning text-center py-3">
  <small>© 2006 Pixar Animation Studios</small>
</footer>

<script>
  function toggleMode(){
    document.body.classList.toggle("dark-mode");
    document.getElementById("modeIcon").textContent =
      document.body.classList.contains("dark-mode") ? "☀️" : "🌙";
  }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
