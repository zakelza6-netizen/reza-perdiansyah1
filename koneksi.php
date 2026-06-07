<?php
$conn = mysqli_connect("localhost", "root", "", "tiket_pesawat");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>