<?php
$films = [
    [
        "judul" => "Goat",
        "genre" => "Animasi / Komedi / Keluarga / Olahraga",
        "durasi" => "± 100 menit",
        "jam" => "14.30 WIB",
        "harga" => "Rp 80.000",
        "img" => "https://encrypted-tbn3.gstatic.com/images?q=tbn:ANd9GcSg79pV24c113Uvl_naHb3UpIbKrrUN25B9_7LevgghnE2rMxpB",
        "deskripsi" => "Kisah Will, seekor kambing kecil dengan mimpi besar menjadi pemain profesional roarball."
    ],
    [
        "judul" => "Sore: Istri dari Masa Depan",
        "genre" => "Romantis / Drama / Fantasi",
        "durasi" => "± 105 menit",
        "jam" => "19.00 WIB",
        "harga" => "Rp 65.000",
        "img" => "https://upload.wikimedia.org/wikipedia/id/a/ad/Poster_Film_Sore.jpg",
        "deskripsi" => "Wanita misterius dari masa depan mencoba mengubah hidup seorang pria."
    ],
    [
        "judul" => "Five Nights at Freddy's 2",
        "genre" => "Horor / Thriller",
        "durasi" => "± 110 menit",
        "jam" => "21.00 WIB",
        "harga" => "Rp 70.000",
        "img" => "https://upload.wikimedia.org/wikipedia/en/1/11/Five_Nights_At_Freddy's_2_Movie_Poster.png",
        "deskripsi" => "Teror animatronik kembali menghantui penjaga malam."
    ],
    [
        "judul" => "Jumbo",
        "genre" => "Animasi / Keluarga / Petualangan",
        "durasi" => "± 102 menit",
        "jam" => "11.00 WIB",
        "harga" => "Rp 60.000",
        "img" => "https://upload.wikimedia.org/wikipedia/id/thumb/e/e6/Poster_film_Jumbo.jpg/250px-Poster_film_Jumbo.jpg",
        "deskripsi" => "Don ingin membuktikan kemampuannya melalui pertunjukan bakat."
    ],
    [
        "judul" => "Rangga & Cinta",
        "genre" => "Romantis / Musikal / Remaja",
        "durasi" => "± 119 menit",
        "jam" => "15.45 WIB",
        "harga" => "Rp 70.000",
        "img" => "https://upload.wikimedia.org/wikipedia/en/thumb/7/7b/Rangga_%26_Cinta.jpg/250px-Rangga_%26_Cinta.jpg",
        "deskripsi" => "Versi musikal kisah cinta legendaris remaja SMA."
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TIket Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body style="background-image: none; background-color: var(--primary-color); display: flex; flex-direction: column; justify-content: center;">
  <?php include(__DIR__ . "/components/navbar.php") ?>
  <!-- container awal -->
  <div class="container">
    <div class="px-4 my-5 text-center border-bottom"> 
      <h1 class="display-4 fw-bold title">NIKMATI <span style="color: #8E1616;">FILM</span> FAVORITMU</h1> 
      <div class="col-lg-6 mx-auto"> 
        <p class="lead mb-4" style="color: var(--text-color);">
          Di balik layar yang menyala, selalu ada kisah yang siap menginspirasi, menghibur, dan menggetarkan hati. Melalui layanan ini, kami menghadirkan kemudahan bagi Anda untuk memesan tiket dan menjadi bagian dari setiap momen tak terlupakan di bioskop.
        </p> 
      </div> 
    </div>
  </div>

  <!-- container card -->
  <div class="container" style="color: var(--text-color);">
    <p class="section-label"><b>Now Playing</b></p>      
    <div class="row mb-2"> 
      <?php foreach($films as $film) : ?>
      <!-- card film -->
      <div class="col-md-6"> 
        <div class="card row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative"> 
          <div class="col-auto d-none d-lg-block"> 
            <img src="<?= $film["img"] ?>" 
                  alt="Thumbnail" width="200" height="250" class="img-fluid">          
          </div> 
          <div class="col p-4 d-flex flex-column position-static"> 
            <h3 class="mb-0"><?= $film["judul"] ?></h3> 
            <strong class="d-inline-block mb-2" style="color: var(--highligh-color);">Romantis / Musikal / Remaja</strong> 
            <div class="text-secondary"><?= $film["durasi"] ?></div> 
            <div class="text-secondary">Tayang pukul <?= $film["jam"] ?></div> 
            <p class="card-text mb-auto">
              <?= $film["deskripsi"] ?>
            </p> 
            <button class="btn btn-outline-secondary px-4 rounded-pill" type="button">
              Rp 70.000
            </button>          
          </div> 
        </div> 
      </div> 
      <?php endforeach; ?>
    </div>
  </div>

  <div class="d-flex justify-content-center ">
    <a href="formPesan.php" class="btn btn-lg btn-primary ">Pesan Sekarang</a>
  </div>
  <br><br><br>

</body>
</html>