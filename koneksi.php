
<?php

// konfigurasi database
$server = "localhost";
$user = "root";
$password = "";
$nama_database = "calon_siswa";

// membuat koneksi ke database
$db = mysqli_connect(
    $server,
    $user,
    $password,
    $nama_database
);

// cek koneksi database
if (!$db) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}

?>
