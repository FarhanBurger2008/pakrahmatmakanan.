<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    </style>
</head>
<body>
    <center>
    <fieldset>
    <h2>PESAN TIKET</h2>
    <form method="post">
        <label>Nama Pembeli</label>
        <input type="text" name="nama" required><br><br>

        <label>Jenis film</label>
        <select name="jenis_film" required>
            <option value="2D">2D(40.000)</option>
            <option value="3D">3D(60.000)</option>
            <option value="IMAX">IMAX(100.000)</option>
        </select><br><br>

        <label>Jumlah Tiket</label>
        <input type="number" name="jumlah_tiket" required>
        <br><br>
        <input type="submit" name="tiket" value="pesan tiket"><br>
    </form>
    </fieldset>

<?php
if (isset($_POST['tiket'])) {
    $nama = $_POST['nama'];
    $jenis_film = $_POST['jenis_film'];
    $jumlah_tiket = $_POST['jumlah_tiket'];

    $harga = 0;
    if ($jenis_film == "2D") {
        $harga = 40000;
    } elseif ($jenis_film == "3D") {
        $harga = 60000;
    } elseif ($jenis_film == "IMAX") {
        $harga = 100000;
    }

    $total = $harga * $jumlah_tiket;

    $diskon = 0;
    if ($jumlah_tiket >= 5) {
        $diskon = 0.2 * $total;
    } elseif ($jumlah_tiket >= 3) {
        $diskon = 0.1 * $total;
    }

    $total_bayar = $total - $diskon;

    echo "<h3>Struk Pemesanan</h3>";
    echo "Nama Pembeli : $nama <br>";
    echo "Jenis Film : $jenis_film <br>";
    echo "Harga per Tiket : Rp " . number_format($harga, 0, ',', '.') . "<br>";
    echo "Jumlah Tiket : $jumlah_tiket <br>";
    echo "Total Harga : Rp " . number_format($total, 0, ',', '.') . "<br>";
    echo "Diskon : Rp " . number_format($diskon, 0, ',', '.') . "<br>";
    echo "<b>Total Bayar : Rp " . number_format($total_bayar, 0, ',', '.') . "</b><br>";
}
?>
</cente r>
</body>
</html>