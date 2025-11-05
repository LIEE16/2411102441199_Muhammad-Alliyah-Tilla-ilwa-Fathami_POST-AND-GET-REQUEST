<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Perhitungan Saldo</title>
</head>
<body>
    
    <h2>Hasil Perhitungan Saldo Akhir</h2>

    <?php
    // 1. Memeriksa apakah form sudah disubmit
    if (isset($_POST['submit'])) {
        
        // 2. Mengambil data dari form
        $saldo_awal   = (float)$_POST['saldo_awal'];
        $bunga_persen = (float)$_POST['bunga_perbulan'];
        $lama_bulan   = (int)$_POST['lama_bulan'];

        // 3. Melakukan perhitungan (Bunga Tunggal)
        $bunga_desimal = $bunga_persen / 100;
        $total_bunga = $saldo_awal * $bunga_desimal * $lama_bulan;
        $saldo_akhir = $saldo_awal + $total_bunga;

        // 4. Menampilkan data input dan hasil perhitungan
        echo "<p>Data yang Anda masukkan:</p>";
        echo "<ul>";
        echo "<li><strong>Saldo Awal:</strong> Rp " . number_format($saldo_awal, 0, ',', '.') . "</li>";
        echo "<li><strong>Bunga per Bulan:</strong> " . $bunga_persen . "%</li>";
        echo "<li><strong>Lama Menabung:</strong> " . $lama_bulan . " bulan</li>";
        echo "</ul>";
        
        echo "<hr>";
        
        echo "<div>";
        echo "<p>Total Bunga yang Diperoleh: Rp " . number_format($total_bunga, 0, ',', '.') . "</p>";
        echo "<p><strong>Saldo Akhir Anda setelah $lama_bulan bulan adalah:</strong></p>";
        echo "<h3>Rp " . number_format($saldo_akhir, 0, ',', '.') . "</h3>";
        echo "</div>";

    } else {
        // Jika file ini diakses langsung tanpa melalui form
        echo "<p>Silakan isi form terlebih dahulu untuk menghitung.</p>";
    }
    ?>

    <br>
    <a href="index.html">Kembali ke Form</a>

</body>
</html>