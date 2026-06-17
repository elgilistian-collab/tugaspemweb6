<?php
include 'koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM buku");
?>

<h2>Data Buku</h2>

<a href="tambah.php">Tambah Buku</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Tahun</th>
        <th>Aksi</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $row['id']; ?></td>
        <td><?= $row['judul']; ?></td>
        <td><?= $row['penulis']; ?></td>
        <td><?= $row['tahun']; ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id']; ?>">Edit</a>
            <a href="hapus.php?id=<?= $row['id']; ?>">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>