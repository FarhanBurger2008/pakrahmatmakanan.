<!DOCTYPE html>
<html>
<head>
    <title>Sewa Lapangan Olahraga</title>
</head>
<body>
    <h2>Form Sewa Lapangan</h2>
    <form method="post">
        Nama Penyewa: <input type="text" name="nama" required><br><br>
        Jenis Lapangan:
        <select name="lapangan">
            <option value="Futsal">Futsal - Rp100.000/jam</option>
            <option value="Basket">Basket - Rp80.000/jam</option>
            <option value="Badminton">Badminton - Rp50.000/jam</option>
        </select><br><br>
        Lama Sewa (jam): <input type="number" name="jam" min="1" required><br><br>
        <input type="submit" value="Sewa Lapangan">
    </form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $lapangan = $_POST['lapangan'];
    $jam = $_POST['jam'];

    if ($lapangan == "Futsal") $tarif = 100000;
    elseif ($lapangan == "Basket") $tarif = 80000;
    else $tarif = 50000;

    $total = $tarif * $jam;

    if ($jam >= 5) $diskon = 0.20;
    elseif ($jam >= 3) $diskon = 0.10;
    else $diskon = 0;

    $potongan = $total * $diskon;
    $bayar = $total - $potongan;

    echo "<hr><h3>Nota Sewa</h3>";
    echo "Nama: $nama<br>";
    echo "Lapangan: $lapangan<br>";
    echo "Lama Sewa: $jam jam<br>";
    echo "Tarif per Jam: Rp ".number_format($tarif,0,",",".")."<br>";
    echo "Total: Rp ".number_format($total,0,",",".")."<br>";
    echo "Diskon: ".($diskon*100)."%<br>";
    echo "<b>Total Bayar: Rp ".number_format($bayar,0,",",".")."</b>";
}
?>
</body>
</html>
