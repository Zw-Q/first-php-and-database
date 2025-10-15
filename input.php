<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h3>Data Barang</h3>
    <form action="" method="post">
        <table>
            <tr>
                <td width="110">Kode Barang</td>
                <td><input type="number" name="kode_barang"></td>
            </tr>
            <tr>
                <td>Nama Barang</td>
                <td><input type="text" name="nama_barang"></td>
            </tr>
            <tr>
                <td>Harga Barang</td>
                <td><input type="number" name="harga_barang"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value ="kirim" name = "proses"></td>
            </tr>
    </table>
    </form>
    <?php
    include "koneksi.php";

    if (isset($_POST['proses'])) {
        mysqli_query($koneksi, "insert into barang set
        kode_barang = '$_POST[kode_barang]',
        nama_barang = '$_POST[nama_barang]',
        harga_barang = '$_POST[harga_barang]'");
        
    echo"Data barang baru telah tersimpan";
    header("location: tampil.php");
    }
    
    ?>
</body>
</html>