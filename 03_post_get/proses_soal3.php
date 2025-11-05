<html>
<head>
    <title>Data Pendaftar</title>
</head>
<body>
    <?php
    
    if (isset($_POST['submit'])) {

        $nama = $_POST['nama'] ?? '';
        $tempat_lahir = $_POST['tempat_lahir'] ?? '';
        $tgl = $_POST['tgl'] ?? '';
        $bln = $_POST['bln'] ?? '';
        $thn = $_POST['thn'] ?? '';
        $alamat = $_POST['alamat'] ?? '';
        $jk = $_POST['jk'] ?? 'Tidak diisi'; 
        $sekolah = $_POST['sekolah'] ?? '';
        $uan = $_POST['uan'] ?? '';

        $tanggal_lahir = $tgl . "-" . $bln . "-" . $thn;

        echo "<h1>Data Pendaftar</h1>";
        echo "<p>Terimakasih <strong>" . htmlspecialchars($nama) . "</strong> sudah mengisi form pendaftaran.</p>";
        
        echo "<table>";
        echo "<tr><td>Nama Lengkap</td><td>:</td><td>" . htmlspecialchars($nama) . "</td></tr>";
        echo "<tr><td>Tempat Lahir</td><td>:</td><td>" . htmlspecialchars($tempat_lahir) . "</td></tr>";
        echo "<tr><td>Tanggal Lahir</td><td>:</td><td>" . htmlspecialchars($tanggal_lahir) . "</td></tr>";
        echo "<tr><td>Alamat Rumah</td><td>:</td><td>" . htmlspecialchars($alamat) . "</td></tr>";
        echo "<tr><td>Jenis Kelamin</td><td>:</td><td>" . htmlspecialchars($jk) . "</td></tr>";
        echo "<tr><td>Asal Sekolah</td><td>:</td><td>" . htmlspecialchars($sekolah) . "</td></tr>";
        echo "<tr><td>Nilai UAN</td><td>:</td><td>" . htmlspecialchars($uan) . "</td></tr>";
        echo "</table>";
        
    } else {
        
        echo "<h1>Akses Ilegal</h1>";
        echo "<p>Anda harus mengisi form terlebih dahulu.</p>";
        echo "<a href='soal3.php'>Kembali ke Form</a>";
    }
    ?>
</body>
</html>