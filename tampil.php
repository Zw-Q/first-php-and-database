<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <head>
        <title>Data Barang</title>
        <link rel="stylesheet" href="styletampil1.css">
    </head>

</head>

<body>
    <h2 align="center"> DATA BARANG </h2>
    <p align="center">halaman input klik <a href="input.php">disini</a></p>
    <p align="center"><a href="logout.php">Logout</a>
    <table align="center" border="1">
        <tr>
            <th>NO</th>
            <th>KODE BARANG BARU</th>
            <th>NAMA BARANG</th>
            <th>HARGA BARANG</th>
            <th>OPTION</th>
        </tr>

        <?php
        include "koneksi.php";
        $no = 1;
        $ambildata = mysqli_query($koneksi, "select * from barang");
        while ($tampil = mysqli_fetch_array($ambildata)) {

            echo "
    <tr>
        <td>$no</td>
        <td>$tampil[kode_barang]</td>
        <td>$tampil[nama_barang]</td>
        <td>$tampil[harga_barang]</td>
        <td>
        <a href='update.php?update=$tampil[kode_barang]'>
        <input type='button' value='Edit'>
        </a>
        <a href='?hapus=$tampil[kode_barang]'onClick=\"return confirm(' Hapus apa enggak');\">
        <input type='button' value='Hapus'>
        </a>
        </td>
    </tr>";
            $no++;
        }
        ?>
    </table>
    <?php
    if (isset($_GET['hapus'])) {
        mysqli_query($koneksi, "delete from barang where kode_barang='$_GET[hapus]'")
            or die(mysqli_error($koneksi));

        echo "<p align='center'> Data anda berhasil dihapus dari database</p>";
        echo "<meta http-equiv=refresh content=10;URL='tampil.php'>";
    }

    ?>
</body>

</html>