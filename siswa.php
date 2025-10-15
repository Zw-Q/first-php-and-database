<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Data Siswa</h3>
    <form action ="" method ="post">
        <table>
            <tr>
                <td width = "110">NIS</td>
                <td><input type="number" name ="NIS"></td>
            </tr>
            <tr>
                <td>Nama Siswa</td>
                <td><input type="text" name ="Nama_Siswa"></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td><input type="number" name ="Kelas"></td>
            </tr>
            <tr>
                <td>Jurusan</td>
                <td>
                    <select name="Jurusan" id="">
                        <option value="RPL">RPL</option>
                        <option value="TKJ">TKJ</option>
                        <option value="TBSM">TBSM</option>
                        <option value="TKR">TKR</option>
                        <option value="TEI">TEI</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><textarea name="Alamat"></textarea></td>
            </tr>
            <tr>
                <td>No Hp</td>
                <td><input type="number" name ="No_Hp"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value ="kirim" name ="mengirim"></td>
            </tr>
        </table>
    </form>
    <?php
    include "koneksi_siswa.php";

    if (isset($_POST['mengirim'])){
        mysqli_query($koneksi_siswa, "insert into datasiswa set
        NIS = '$_POST[NIS]',
        Nama_Siswa = '$_POST[Nama_Siswa]',
        Kelas = '$_POST[Kelas]',
        Jurusan = '$_POST[Jurusan]',
        Alamat = '$_POST[Alamat]',
        No_Hp = '$_POST[No_Hp]'");

        echo "Data Baru Telah Disimpan";
        header ("location: tampil.php");
    }
    ?>
</body>
</html>