<?php
function cariUsername($username)
{
    global $koneksi;
    $q = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($q, "s", $username);
    mysqli_stmt_execute($q);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($q));
}

function buatAkun($nama, $username, $passwordHash)
{
    global $koneksi;
    mysqli_begin_transaction($koneksi);
    try {
        $q = mysqli_prepare($koneksi, "INSERT INTO petugas (nama) VALUES (?)");
        mysqli_stmt_bind_param($q, "s", $nama);
        if (!mysqli_stmt_execute($q)) {
            throw new Exception("gagal simpan petugas");
        }
        $petugasId = mysqli_insert_id($koneksi);

        $q = mysqli_prepare($koneksi, "INSERT INTO users (username, password, nama, peran, petugas_id) VALUES (?, ?, ?, 'housekeeping', ?)");
        mysqli_stmt_bind_param($q, "sssi", $username, $passwordHash, $nama, $petugasId);
        if (!mysqli_stmt_execute($q)) {
            throw new Exception("gagal simpan akun");
        }
        mysqli_commit($koneksi);
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        throw $e;
    }
}