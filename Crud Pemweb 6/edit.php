<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM buku WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun = $_POST['tahun'];

    mysqli_query($conn,
    "UPDATE buku SET
    judul='$judul',
    penulis='$penulis',
    tahun='$tahun'
    WHERE id='$id'");

    header("Location:index.php");
}
?>

<form method="POST">
    Judul:<br>
    <input type="text" name="judul"
    value="<?= $row['judul']; ?>"><br><br>

    Penulis:<br>
    <input type="text" name="penulis"
    value="<?= $row['penulis']; ?>"><br><br>

    Tahun:<br>
    <input type="number" name="tahun"
    value="<?= $row['tahun']; ?>"><br><br>

    <button type="submit" name="update">
        Update
    </button>
</form>