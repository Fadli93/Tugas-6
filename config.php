<?php
$koneksi = mysqli_connect("localhost", "root", "123", "sika");

if(!$koneksi){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
