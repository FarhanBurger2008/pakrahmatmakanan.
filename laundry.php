<!DOCTYPE html>
<html>
<head>
    <title>Layanan Laundry</title>
</head>
<body>
    <h2>Form Laundry</h2>
    <form method="post">
        Nama Pelanggan: <input type="text" name="nama" required><br><br>
        Jenis Layanan:
        <select name="layanan">
            <option value="Laundry Kiloan">Laundry Kiloan - Rp7.000/kg</option>
            <option value="Laundry Express">Laundry Express - Rp10.000/kg</option>
            <option value="Laundry Satuan">Laundry Satuan - Rp5.000/pcs</option>
        </select><br><br>
        Jumlah (kg/pcs): <input type="number" name="jumlah" min="1" required><br><br>
        <input type="submit" value="Proses Laundry">
    </form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $layanan = $_POST['layanan'];
    $jumlah = $_POST['jumlah'];

    if ($layanan == "Laundry Kiloan") $tarif = 7000;
    elseif ($layanan == "Laundry Express") $tarif = 10000;
    else $tarif = 5000;

    $total = $tarif * $jumlah;

    if ($jumlah >= 10) $diskon = 0.20;
    elseif ($jumlah >= 5) $diskon = 0.10;
    else $diskon = 0;

    $potongan = $total * $diskon;
    $bayar = $total - $potongan;

    echo "<hr><h3>Struk Laundry</h3>";
    echo "Nama: $nama<br>";
    echo "Layanan: $layanan<br>";
    echo "Jumlah: $jumlah<br>";
    echo "Tarif: Rp ".number_format($tarif,0,",",".")."<br>";
    echo "Total: Rp ".number_format($total,0,",",".")."<br>";
    echo "Diskon: ".($diskon*100)."%<br>";
    echo "<b>Total Bayar: Rp ".number_format($bayar,0,",",".")."</b>";
}
?>
</body>
</html>
