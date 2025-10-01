<!DOCTYPE html>
<html>
<head>
    <title>Pemesanan Tiket Transportasi</title>
</head>
<body>
    <h2>Form Pemesanan Tiket Transportasi</h2>
    <form method="post">
        Nama: <input type="text" name="nama" required><br><br>
        Jenis Transportasi:
        <select name="transport">
            <option value="Kereta">Kereta - Rp100.000</option>
            <option value="Pesawat">Pesawat - Rp500.000</option>
            <option value="Kapal">Kapal - Rp200.000</option>
            <option value="Bus">Bus - Rp80.000</option>
        </select><br><br>
        Jumlah Tiket: <input type="number" name="jumlah" min="1" required><br><br>
        <input type="submit" value="Pesan Tiket">
    </form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $transport = $_POST['transport'];
    $jumlah = $_POST['jumlah'];

    if ($transport == "Kereta") $harga = 100000;
    elseif ($transport == "Pesawat") $harga = 500000;
    elseif ($transport == "Kapal") $harga = 200000;
    else $harga = 80000;

    $total = $harga * $jumlah;

    if ($jumlah >= 3) $diskon = 0.15;
    else $diskon = 0;

    $potongan = $total * $diskon;
    $bayar = $total - $potongan;

    echo "<hr><h3>Tiket Perjalanan</h3>";
    echo "Nama: $nama<br>";
    echo "Transportasi: $transport<br>";
    echo "Jumlah Tiket: $jumlah<br>";
    echo "Harga Satuan: Rp ".number_format($harga,0,",",".")."<br>";
    echo "Total: Rp ".number_format($total,0,",",".")."<br>";
    echo "Diskon: ".($diskon*100)."%<br>";
    echo "<b>Total Bayar: Rp ".number_format($bayar,0,",",".")."</b>";
}
?>
</body>
</html>
