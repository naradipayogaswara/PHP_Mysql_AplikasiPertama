<?php
include 'koneksi.php';

$id = $_GET['id'];

$sql = "SELECT * FROM mahasiswa WHERE Id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result); 

if (isset($_POST['submit'])) {
        $npm = $_POST['npm'];
        $nama = $_POST['nama'];
        $umur = $_POST['umur'];
        $jenis_kelamin = $_POST['jenis_kelamin'];

        // masukkan data ke dalam tabel 
        $sql = "UPDATE mahasiswa SET NPM = '$npm', nama = '$nama', umur = $umur, jenis_kelamin = '$jenis_kelamin' WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            echo "Data berhasil diubah";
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
    <title>Document</title>
</head>
<body>
    <h2>EDIT Data Mahasiswa</h2> <br>
     <a href="index.php">kembali</a>

        <form action="edit_data.php?id=<?= $row['id'];?>"method="post">
            <label for="npm">NPM :</label>
            <input type="text" name="npm" id="npm" placeholder="237006xxx" value="<?= $row['NPM']; ?>"><br><br>
            <label for="nama">Nama : </label>
            <input type="text" name="nama" id="nama" placeholder="nama" value="<?= $row['nama']; ?>"><br><br>
            <label for="umur">Umur : </label>
            <input type="number" name="umur" id="umur" value="<?= $row['umur']; ?>"><br><br>
            <label for="jenis_kelamin">jenis_kelamin :</label>
            <select name="jenis_kelamin" id="jenis_kelamin">
                <option value="laki-laki" <?= ($row['jenis_kelamin'] == 'laki-laki') ? 'selected' : ''; ?>>laki-laki</option>
                <option value="perempuan" <?= ($row['jenis_kelamin'] == 'perempuan') ? 'selected' : ''; ?>>perempuan</option>
            </select><br><br>
            <button type="submit" value="submit" name="submit">Edit Data </button>
        </form>

</body>
</html>