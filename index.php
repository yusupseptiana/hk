<?php
session_start();
require_once "config/koneksi.php";
require_once "controller/controller_login.php";
require_once "controller/controller_jadwal.php";

$aksi = $_SERVER['REQUEST_METHOD'] == "POST" ? ($_POST['aksi'] ?? "") : "";

if ($aksi == "keluar") {
    prosesKeluar();
    header("Location: index.php");
    exit;
}

if ($aksi == "masuk") {
    $galat = prosesMasuk($_POST);
    if ($galat != "") {
        $_SESSION['pesan_login'] = $galat;
    }
    header("Location: index.php");
    exit;
}

if ($aksi == "daftar" && !isset($_SESSION['user_id'])) {
    $hasil = prosesDaftar($_POST);
    if ($hasil['ok']) {
        $_SESSION['pesan_ok'] = $hasil['pesan'];
        header("Location: index.php");
    } else {
        $_SESSION['pesan_daftar'] = $hasil['pesan'];
        $_SESSION['isi_lama'] = ["nama" => $_POST['nama'] ?? "", "username" => $_POST['username'] ?? ""];
        header("Location: index.php?halaman=daftar");
    }
    exit;
}

if (!isset($_SESSION['user_id'])) {
    if (($_GET['halaman'] ?? "") == "daftar") {
        $pesan = $_SESSION['pesan_daftar'] ?? "";
        $lama = $_SESSION['isi_lama'] ?? [];
        unset($_SESSION['pesan_daftar'], $_SESSION['isi_lama']);
        tampilDaftar($pesan, $lama);
        exit;
    }
    $pesan = $_SESSION['pesan_login'] ?? "";
    $pesanOk = $_SESSION['pesan_ok'] ?? "";
    unset($_SESSION['pesan_login'], $_SESSION['pesan_ok']);
    tampilLogin($pesan, $pesanOk);
    exit;
}

$admin = ($_SESSION['peran'] ?? "") == "admin";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (!$admin && ($_POST['aksi'] ?? "") != "keterangan") {
        $_SESSION['pesan'] = "Hanya admin yang boleh mengubah data.";
        header("Location: index.php");
        exit;
    }
    $_SESSION['pesan'] = prosesAksi($_POST['aksi'] ?? "", $_POST);
    $halaman = ($_POST['halaman'] ?? "") == "data" ? "data" : "jadwal";
    header("Location: index.php?halaman=$halaman");
    exit;
}

require "halaman_tampil.php";