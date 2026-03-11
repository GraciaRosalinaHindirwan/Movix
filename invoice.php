<?php

$nama = $_POST['nama'];
$email = $_POST['email'];
$film = $_POST['film'];
$jumlah = $_POST['jumlah'];
$kursi = $_POST['kursi'];
$bayar = $_POST['bayar'];

$harga = 50000;
$total = $jumlah * $harga;

?>

<!DOCTYPE html>
<html>
<head>
<title>Invoice Pemesanan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body style="display: flex; flex-direction: column; justify-content: center;">
    
<?php include(__DIR__ . "/components/navbar.php") ?>

<div class="container mt-5">

<div class="card shadow">
<div class="card-header" style="color: var(--text-color); background-color:var(--secondary-color);">
<h3>Invoice Pemesanan Tiket</h3>
</div>

<div class="card-body">

<table class="table">

<tr>
<td>Nama</td>
<td><?= $nama ?></td>
</tr>

<tr>
<td>Email</td>
<td><?= $email ?></td>
</tr>

<tr>
<td>Film</td>
<td><?= $film ?></td>
</tr>

<tr>
<td>Jumlah Tiket</td>
<td><?= $jumlah ?></td>
</tr>

<tr>
<td>Kursi</td>
<td><?= $kursi ?></td>
</tr>

<tr>
<td>Metode Pembayaran</td>
<td><?= $bayar ?></td>
</tr>

<tr>
<td>Harga per tiket</td>
<td>Rp <?= number_format($harga) ?></td>
</tr>

<tr >
<td style="background-color: var(--highligh-color); "><b>Total Bayar</b></td>
<td style="background-color: var(--highligh-color);"><b>Rp <?= number_format($total) ?></b></td>
</tr>

</table>

<a href="formPesan.php" class="btn btn-primary">Pesan Lagi</a>

</div>
</div>

</div>

</body>
</html>