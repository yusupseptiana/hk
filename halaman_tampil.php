<?php
if (!function_exists("tampilJadwal")) {
    header("Location: index.php");
    exit;
}

$pesan = $_SESSION['pesan'] ?? "";
unset($_SESSION['pesan']);

if (($_GET['halaman'] ?? "") == "data" && ($_SESSION['peran'] ?? "") == "admin") {
    tampilData($pesan);
} elseif (($_GET['halaman'] ?? "") == "rekap") {
    tampilRekap($pesan);
} else {
    tampilJadwal($pesan);
}