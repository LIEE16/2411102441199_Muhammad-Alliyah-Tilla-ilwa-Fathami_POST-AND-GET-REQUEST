<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Perhitungan Pecahan</title>
</head>
<body>
    
    <h2>Hasil Perhitungan Pecahan Uang</h2>

    <?php
    // Memeriksa apakah form sudah disubmit
    if (isset($_POST['submit'])) {
        
        // 1. Mengambil data jumlah uang dari form
        $jumlah_uang = (int)$_POST['jumlah_uang'];
        
        // Menyimpan sisa uang untuk perhitungan berikutnya, 
        // dimulai dengan jumlah uang awal.
        $sisa = $jumlah_uang;

        echo "<p>Jumlah Uang Anda: <strong>Rp " . number_format($jumlah_uang, 0, ',', '.') . "</strong></p>";
        echo "<p>Akan dipecah menjadi:</p>";
        echo "<ul>";

        // 2. Logika Perhitungan Pecahan

        // Pecahan Rp 100.000
        $pecahan_100rb = floor($sisa / 100000);
        $sisa = $sisa % 100000;
        echo "<li><strong>Rp 100.000,-</strong> : " . $pecahan_100rb . " lembar</li>";

        // Pecahan Rp 50.000
        $pecahan_50rb = floor($sisa / 50000);
        $sisa = $sisa % 50000;
        echo "<li><strong>Rp 50.000,-</strong> : " . $pecahan_50rb . " lembar</li>";
        
        // Pecahan Rp 20.000
        $pecahan_20rb = floor($sisa / 20000);
        $sisa = $sisa % 20000;
        echo "<li><strong>Rp 20.000,-</strong> : " . $pecahan_20rb . " lembar</li>";

        // Pecahan Rp 5.000
        $pecahan_5rb = floor($sisa / 5000);
        $sisa = $sisa % 5000;
        echo "<li><strong>Rp 5.000,-</strong> : " . $pecahan_5rb . " lembar</li>";

        // Pecahan Rp 100
        $pecahan_100 = floor($sisa / 100);
        $sisa = $sisa % 100;
        echo "<li><strong>Rp 100,-</strong> : " . $pecahan_100 . " koin</li>";

        // Pecahan Rp 50
        $pecahan_50 = floor($sisa / 50);
        $sisa = $sisa % 50;
        echo "<li><strong>Rp 50,-</strong> : " . $pecahan_50 . " koin</li>";

        echo "</ul>";
        
        // 3. Menampilkan jika ada sisa uang
        if ($sisa > 0) {
            echo "<hr>";
            echo "<p><strong>Sisa uang</strong> yang tidak dapat dipecah: <strong>Rp " . number_format($sisa, 0, ',', '.') . "</strong></p>";
        }

    } else {
        // Jika file ini diakses langsung tanpa melalui form
        echo "<p>Silakan isi form terlebih dahulu untuk menghitung.</p>";
    }
    ?>

    <br>
    <a href="index.html">Kembali ke Form</a>

</body>
</html>