<?php
include "koneksi.php";
if (isset($_POST['submit'])) {
    $npm = $_POST['npm'];
    $nama = $_POST['nama'];
    $umur = $_POST['umur'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    // masukkan data ke dalam tabel 
    $sql = "INSERT INTO mahasiswa (NPM, nama, umur, jenis_kelamin) VALUES ($npm, '$nama', $umur, '$jenis_kelamin');";
    if (mysqli_query($conn, $sql)) {
        echo "Data berhasil ditambahkan";
    } else {
        echo "Error : ". $sql . "<br>" . mysqli_error($conn);
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah data Mahasiswa</title>
</head>
<body>
    <a href="index.php">Kembali</a>
    <h2>Tambah data Mahasiswa</h2>
    <form action="tambah_data.php" method="post">
        <label for="npm">npm</label>
        <input type="text" name="npm" id="npm" placeholder="123456789"><br><br>
        <label for="nama">nama</label>
        <input type="text" name="nama" id="nama" placholder="nama"><br><br>
        <label for="umur">umur</label>
        <input type="number" name="umur" id="umur"><br><br>
        <label for="jenis_kelamin">jenis_kelamin</label>
        <select name="jenis_kelamin" id="jenis_kelamin">
            <option value="laki-laki">laki-laki</option>
            <option value="perempuan">perempuan</option>
        </select><br><br>
        <button type="submit" value="submit" name="submit">Tambah data</button></button>
    </form>
</body>
</html>
