<!DOCTYPE html>
<html>
<head>
    <title>Parkir Kendaraan</title>
</head>
<body>
    <h2>Form Parkir Kendaraan</h2>
    <form method="post">
        Plat Nomor: <input type="text" name="plat" required><br><br>
        Jenis Kendaraan:
        <select name="jenis">
            <option value="Motor">Motor - Rp2.000/jam</option>
            <option value="Mobil">Mobil - Rp5.000/jam</option>
            <option value="Bus">Bus - Rp10.000/jam</option>
        </select><br><br>
        Lama Parkir (jam): <input type="number" name="jam" min="1" required><br><br>
        <input type="submit" value="Cetak Karcis">
    </form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $plat = $_POST['plat'];
    $jenis = $_POST['jenis'];
    $jam = $_POST['jam'];

    if ($jenis == "Motor") $tarif = 2000;
    elseif ($jenis == "Mobil") $tarif = 5000;
    else $tarif = 10000;

    $total = $tarif * $jam;

    if ($jam > 10) $diskon = 0.10;
    else $diskon = 0;

    $potongan = $total * $diskon;
    $bayar = $total - $potongan;

    echo "<hr><h3>Karcis Parkir</h3>";
    echo "Plat Nomor: $plat<br>";
    echo "Jenis Kendaraan: $jenis<br>";
    echo "Lama Parkir: $jam jam<br>";
    echo "Tarif per Jam: Rp ".number_format($tarif,0,",",".")."<br>";
    echo "Total: Rp ".number_format($total,0,",",".")."<br>";
    echo "Diskon: ".($diskon*100)."%<br>";
    echo "<b>Total Bayar: Rp ".number_format($bayar,0,",",".")."</b>";
}
?>
</body>
</html>
