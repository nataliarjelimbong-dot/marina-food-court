<?php
$conn = mysqli_connect("localhost", "root", "", "db_marina_food_court");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>