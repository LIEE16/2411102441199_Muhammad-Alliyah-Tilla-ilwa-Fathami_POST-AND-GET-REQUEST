<html>
<head>
    <title>Form Pendaftaran Mahasiswa Baru</title>
</head>
<body>
    <h1>Form Pendaftaran Mahasiswa Baru </h1>
    
    <form method="post" action="proses_soal3.php">
        <table>
            <tr>
                <td>Nama Lengkap</td>
                <td>:</td>
                <td><input type="text" name="nama" size="30"></td>
            </tr>
            <tr>
                <td>Tempat Lahir</td>
                <td>:</td>
                <td><input type="text" name="tempat_lahir" size="30"></td>
            </tr>
            <tr>
                <td>Tanggal Lahir</td>
                <td>:</td>
                <td>
                    <select name="tgl">
                        <?php 
                        // Loop PHP untuk tanggal
                        for ($i = 1; $i <= 31; $i++) {
                            echo "<option value='$i'>$i</option>"; 
                        }
                        ?>
                    </select>
                    <select name="bln">
                        <?php 
                        // Loop PHP untuk bulan
                        for ($i = 1; $i <= 12; $i++) {
                            echo "<option value='$i'>$i</option>"; 
                        }
                        ?>
                    </select>
                    <select name="thn">
                        <?php 
                        // Loop PHP untuk tahun
                        for ($i = 1980; $i <= 2005; $i++) {
                            echo "<option value='$i'>$i</option>"; 
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Alamat Rumah</td>
                <td>:</td>
                <td><textarea name="alamat" rows="4" cols="30"></textarea></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td>
                    <input type="radio" name="jk" value="Pria"> Pria
                    <input type="radio" name="jk" value="Wanita"> Wanita
                </td>
            </tr>
            <tr>
                <td>Asal Sekolah</td>
                <td>:</td>
                <td><input type="text" name="sekolah" size="30"></td>
            </tr>
            <tr>
                <td>Nilai UAN</td>
                <td>:</td>
                <td><input type="text" name="uan" size="10"></td>
            </tr>
            <tr>
                <td colspan="3">
                    <input type="submit" name="submit" value="Daftar">
                    <input type="reset" name="reset" value="Reset">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>