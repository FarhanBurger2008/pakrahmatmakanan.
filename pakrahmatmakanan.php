<!DOCTYPE html>
<html>
<head>
    <title>Pemesanan Makanan Restoran</title>
</head>
<body>
    <h2>Form Pemesanan Makanan</h2>
    <form method="post">
        Nama: <input type="text" name="nama" required><br><br>
        Menu:
        <select name="menu">
            <option value="Nasi Goreng">Nasi Goreng - Rp20.000</option>
            <option value="Mie Ayam">Mie Ayam - Rp15.000</option>
            <option value="Soto">Soto - Rp18.000</option>
            <option value="Bakso">Bakso - Rp12.000</option>
        </select><br><br>
        Jumlah Porsi: <input type="number" name="porsi" min="1" required><br><br>
        <input type="submit" value="Pesan Makanan">
    </form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $menu = $_POST['menu'];
    $porsi = $_POST['porsi'];

    switch($menu){
        case "Nasi Goreng": $harga = 20000; break;
        case "Mie Ayam": $harga = 15000; break;
        case "Soto": $harga = 18000; break;
        case "Bakso": $harga = 12000; break;
    }

    $total = $harga * $porsi;

    if ($porsi >= 10) $diskon = 0.25;
    elseif ($porsi >= 5) $diskon = 0.15;
    else $diskon = 0;

    $potongan = $total * $diskon;
    $bayar = $total - $potongan;

    echo "<hr><h3>Nota Pemesanan</h3>";
    echo "Nama: $nama<br>";
    echo "Menu: $menu<br>";
    echo "Jumlah Porsi: $porsi<br>";
    echo "Harga Satuan: Rp ".number_format($harga,0,",",".")."<br>";
    echo "Total: Rp ".number_format($total,0,",",".")."<br>";
    echo "Diskon: ".($diskon*100)."%<br>";
    echo "<b>Total Bayar: Rp ".number_format($bayar,0,",",".")."</b>";
}
?>
</body>
</html>
