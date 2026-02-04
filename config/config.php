<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "poin_pelangaran_siswa";

$conn = mysqli_connect ( $host, $user, $password, $dbname ) ;

if (!$conn) {
    die ( "koneksi gagal: " .mysqli_connect_error());
}
?>