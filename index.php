<?php
include "koneksi.php";

$sql = "SELECT * FROM mahasiswa";
$result = mysqli_query($conn, $sql);
$rows = mysqli_fetch_all($result, MYSQLI_ASSOC );
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <a href="tambah_data.php">Tambah data Mahasiswa</a>
    <h2>Daftar Mahasiswa</h2>
    <table border="1" width="600px">
        <thead>
            <tr>
                <th>NPM</th>
                <th>Nama</th>
                <th>Umur</th>
                <th>Jenis Kelamin</th>
                <th>Action</th>
                <th>Hapus data</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $mhs) : ?>
            <tr>
                <th><?=$mhs['NPM'];?></th>
                <th><?=$mhs['nama'];?></th>
                <th><?=$mhs['umur'];?></th>
                <th><?=$mhs['jenis_kelamin'];?></th>
                <th><a href="edit_data.php?id=<?=$mhs['id'];?>">Edit data</a></th>
                <th><a href="hapus_data.php?id=<?= $mhs['id']; ?>">Hapus Data</a></th>
            </tr>
        <?php endforeach; ?>        
        </tbody>
    </table>
</body>
</html>