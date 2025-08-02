<?php
include 'koneksi.php';

$id = $_GET['id'];
$sql = "DELETE FROM mahasiswa WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo "data berhasil di hapus";
} else {
    echo "Error" . $sql . "<br>" . mysqli_error($conn);
}

?>
