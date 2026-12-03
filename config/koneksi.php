<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_project");

if (!$koneksi) {
    die("Koneksi database gagal");
}

date_default_timezone_set("Asia/Jakarta");

$tanggalUji = "";
$hariIni = $tanggalUji != "" ? $tanggalUji : date("Y-m-d");