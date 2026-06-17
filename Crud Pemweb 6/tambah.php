<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun = $_POST['tahun'];

    mysqli_query($conn,
    "INSERT INTO buku(judul,penulis,tahun)
    VALUES('$judul','$penulis','$tahun')");

    header("Location:index.php");
}
?>

<h2>Tambah Buku</h2>

<form method="POST">
    Judul:<br>
    <input type="text" name="judul"><br><br>

    Penulis:<br>
    <input type="text" name="penulis"><br><br>

    Tahun:<br>
    <input type="number" name="tahun"><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>