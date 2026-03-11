<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Tiket</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body style="display: flex; flex-direction: column; justify-content: center;">
  <?php include(__DIR__ . "/components/navbar.php") ?>
  <!-- form -->
  <div class="container d-flex justify-content-center" >
    <div class="form-container my-5" >
        <div class="overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 ">
          <div class="title">
            <h1>Form Pemesanan</h1>
          </div>
            <form action="berhasil.php" method="post">
              <div class="row">
              <div class="form-floating mb-3 col">
                  <input type="text" class="form-control" name="nama" id="floatingUsername" placeholder="Nama">
                  <label for="floatingUsername" style="padding-left: 25px;">Nama :</label>
              </div>
              <div class="form-floating col">
                  <input type="email" class="form-control" name="email" id="floatingPassword" placeholder="Email">
                  <label for="floatingPassword" style="padding-left: 25px;">Email :</label>
              </div>
              </div>
              <div class="form-floating col-md-6 pt-5 form-control">
                <label for="film">Film yang ingin dipesan :</label>
                
                  <input type="radio" name="film" value="goat" > Goat <br>
                  <input type="radio" name="film" value="sore"> Sore <br>
                  <input type="radio" name="film" value="fiveNights"> Five Nights at Freddy's 2 <br>
                  <input type="radio" name="film" value="jumbo"> Jumbo <br>
                  <input type="radio" name="film" value="ranggaCinta"> Rangga & Cinta <br>
              </div>
                <br>
              <div class="row">
                  <div class="form-floating col">
                      <input type="number" class="form-control" id="floatingUsername" placeholder="Jumlah" name="jumlah">
                      <label for="floatingUsername" style="padding-left: 25px;" >Jumlah tiket :</label>
                  </div>
                  <div class="form-floating col ">
                      <input type="text" class="form-control"  id="floatingUsername" placeholder="Contoh: A3, A4" name="kursi">
                      <label for="floatingUsername" style="padding-left: 25px;">Pilih Kursi :</label>
                  </div>
              </div>
              <br>
              <div class="form-floating col-md-6 pt-5 form-control">
                <label for="bayar">Metode pembayaran :</label>
                <div class="row">
                  <div class="col">
                  <input type="radio" name="bayar" id=""> Cash 
                  </div>
                  <div class="col">
                  <input type="radio" name="bayar" id=""> Qris
                  </div>
                </div>
              </div>

                <button type="submit" class="btn btn-md btn-primary">Pesan</button>
                <button type="reset" class="btn btn-outline-primary ">Muat Ulang</button>
            </form>
        </div>
    </div>
  </div>
</body>
</html>