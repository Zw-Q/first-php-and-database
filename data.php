<h2 align="center"> Data Siswa</h2>
<table align="center" border="1">
    <tr>
        <th>No</th>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Harga Barang</th>
    </tr>
<?php
include "koneksi.php";
$no = 1;
$ambildata = mysqli_query($koneksi,"select * from barang");
while($ZwQ = mysqli_fetch_array($ambildata)){
    echo"
    <tr>
         <td>$no</td>
         <td>$ZwQ[kode_barang]</td>
         <td>$ZwQ[nama_barang]</td>
         <td>$ZwQ[harga_barang]</td>
    </tr>";
    $no++;     
}
?>    
</table>
<p align="center">klik Kembali <a href="input.php">disini</a></p>