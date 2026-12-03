<?php
require_once __DIR__ . "/../model/model_user.php";

function tampilLogin($pesan, $pesanOk = "")
{
    include __DIR__ . "/../view/view_login.php";
}

function tampilDaftar($pesan, $lama)
{
    include __DIR__ . "/../view/view_daftar.php";
}

function prosesDaftar($data)
{
    $nama = trim($data['nama'] ?? "");
    $username = trim($data['username'] ?? "");
    $password = $data['password'] ?? "";
    $ulang = $data['ulang'] ?? "";

    if ($nama == "" || strlen($nama) > 50) {
        return ["ok" => false, "pesan" => "Nama wajib diisi (maksimal 50 karakter)."];
    }
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
        return ["ok" => false, "pesan" => "Username 3-30 karakter, hanya huruf, angka, dan underscore."];
    }
    if (strlen($password) < 6) {
        return ["ok" => false, "pesan" => "Password minimal 6 karakter."];
    }
    if ($password !== $ulang) {
        return ["ok" => false, "pesan" => "Konfirmasi password tidak sama."];
    }
    if (cariUsername($username)) {
        return ["ok" => false, "pesan" => "Username sudah dipakai."];
    }

    try {
        buatAkun($nama, $username, password_hash($password, PASSWORD_DEFAULT));
    } catch (Exception $e) {
        return ["ok" => false, "pesan" => "Pendaftaran gagal, coba lagi."];
    }
    return ["ok" => true, "pesan" => "Pendaftaran berhasil. Silakan login."];
}

function prosesMasuk($data)
{
    $username = trim($data['username'] ?? "");
    $password = $data['password'] ?? "";
    $user = cariUsername($username);

    if (!$user || !password_verify($password, $user['password'])) {
        return "Username atau password salah.";
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['peran'] = $user['peran'];
    return "";
}

function prosesKeluar()
{
    $_SESSION = [];
    session_destroy();
}