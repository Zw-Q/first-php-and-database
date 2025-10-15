<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styleupdate.css">
</head>
<body>
<?php
include "koneksi.php";

// Ambil data berdasarkan kode_barang dari parameter URL
if (isset($_GET['update'])) {
    $kode_barang = $_GET['update'];

    $query = mysqli_query($koneksi, "SELECT * FROM barang WHERE kode_barang='$kode_barang'");
    $data = mysqli_fetch_array($query);
}
?>

<h2 align="center">UPDATE DATA BARANG</h2>
<form action="" method="post" >
    <table align="center">
        <tr>
            <td>Kode Barang</td>
            <td><input type="text" name="kode_barang" value="<?php echo $data['kode_barang']; ?>" readonly></td>
        </tr>
        <tr>
            <td>Nama Barang</td>
            <td><input type="text" name="nama_barang" value="<?php echo $data['nama_barang']; ?>"></td>
        </tr>
        <tr>
            <td>Harga Barang</td>
            <td><input type="number" name="harga_barang" value="<?php echo $data['harga_barang']; ?>"></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="update" value="Update">
                <a href="tampil.php"><input type="button" value="Batal"></a>
            </td>
        </tr>
    </table>
</form>

<?php
// Proses update data saat tombol ditekan
if (isset($_POST['update'])) {
    $nama_barang = $_POST['nama_barang'];
    $harga_barang = $_POST['harga_barang'];

    $update = mysqli_query($koneksi, "UPDATE barang SET 
        nama_barang='$nama_barang', 
        harga_barang='$harga_barang' 
        WHERE kode_barang='$kode_barang'");

    if ($update) {
        echo "<p align='center'>Data berhasil diupdate.</p>";
        echo "<meta http-equiv='refresh' content='2;url=tampil.php'>";
    } else {
        echo "<p align='center'>Gagal mengupdate data: " . mysqli_error($koneksi) . "</p>";
    }
}
?>  
</body>
</html>