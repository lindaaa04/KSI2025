<?php
include 'koneksi.php';

$nama = "Linda";
$nim = "23753103";

mysqli_query($conn, "INSERT INTO mahasiswa (nama, nim) VALUES ('$nama', '$nim')");
echo "Data berhasil ditambahkan!";
?>
