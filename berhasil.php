<?php
$nama = $_POST['nama'];
$email = $_POST['email'];
$film = $_POST['film'];
$jumlah = $_POST['jumlah'];
$kursi = $_POST['kursi'];
$bayar = $_POST['bayar'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berhasil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- berhasil (modal) -->
    <div class="modal modal-sheet d-flex align-items-center p-4 py-md-5" tabindex="-1" role="dialog" id="modalSheet"> 
        <div class="modal-dialog"> 
            <div class="modal-content p-4 rounded-4 shadow"> 
                <div class="text-center py-3 border-bottom-0"> 
                    <h1 class="modal-title fs-5">Pemesanan Tiket Berhasil</h1> 
                </div> 
                <div class="modal-body py-0"> 
                    <p>Tiket selanjutnya akan dikirimkan melalui email. Cek email secara berkala!</p>
                    <form action="invoice.php" method="post">
                        <input type="hidden" name="nama" value="<?= $nama ?>">
                        <input type="hidden" name="email" value="<?= $email ?>">
                        <input type="hidden" name="film" value="<?= $film ?>">
                        <input type="hidden" name="jumlah" value="<?= $jumlah ?>">
                        <input type="hidden" name="kursi" value="<?= $kursi ?>">
                        <input type="hidden" name="bayar" value="<?= $bayar ?>">
                        <button type="submit" class="btn btn-primary">Detail Pemesanan</button>
                    </form>
                </div> 
            </div> 
        </div> 
    </div>
</body>
</html>