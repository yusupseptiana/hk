<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Data Kamar & Petugas</title><link rel="stylesheet" href="style.css">
</head>
<body>
<?php $admin = ($_SESSION['peran'] ?? "") == "admin"; ?>
<h1>Data Kamar & Petugas</h1>
<?php $aktif = "data"; include __DIR__ . "/menu.php"; ?>
<hr>
<p class="pesan"><?= htmlspecialchars($pesan) ?></p>

<h3>Tambah Kamar</h3>
<form method="post">
    <input type="hidden" name="halaman" value="data">
    <input type="text" name="nomor" placeholder="Nomor kamar" maxlength="10" required>
    <select name="tipe"><option>standar</option><option>besar</option></select>
    <select name="status"><option>checkout</option><option>terisi</option><option>kosong</option></select>
    Terakhir dibersihkan: <input type="date" name="tanggal" max="<?= $hariIni ?>" required>
    <button name="aksi" value="tambah_kamar">Simpan</button>
</form>

<h3>Daftar Kamar</h3>
<table>
    <tr><th>Nomor</th><th>Tipe</th><th>Status</th><th>Status Pembersihan</th><th>Ditunda</th><th>Aksi</th></tr>
    <?php foreach ($kamar as $k): ?>
    <tr>
        <td><?= htmlspecialchars($k['nomor']) ?></td>
        <td><?= $k['tipe'] ?></td>
        <td>
            <form method="post">
                <input type="hidden" name="halaman" value="data">
                <input type="hidden" name="id" value="<?= $k['id'] ?>">
                <select name="status">
                    <?php foreach (["checkout", "terisi", "kosong"] as $s): ?>
                        <option <?= $s == $k['status'] ? "selected" : "" ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
                <button name="aksi" value="ubah_status">Ubah</button>
            </form>
        </td>
        <td>
            <?php if ($k['tunda_minggu'] == $senin): ?>
                Diundur ke minggu depan
            <?php elseif ($k['skor'] > 0): ?>
                Belum dibersihkan
            <?php elseif ($k['minggu'] == 0): ?>
                Sudah selesai
            <?php else: ?>
                Belum perlu dibersihkan
            <?php endif; ?>
        </td>
        <td><?= $k['jumlah_tunda'] ?>x</td>
        <td>
            <form method="post" onsubmit="return confirm('Hapus kamar ini?')">
                <input type="hidden" name="halaman" value="data">
                <input type="hidden" name="id" value="<?= $k['id'] ?>">
                <button name="aksi" value="hapus_kamar">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<h3>Tambah Petugas</h3>
<form method="post">
    <input type="hidden" name="halaman" value="data">
    <input type="text" name="nama" placeholder="Nama petugas" maxlength="50" required>
    <button name="aksi" value="tambah_petugas">Simpan</button>
</form>

<h3>Daftar Petugas</h3>
<table>
    <tr><th>Nama</th><th>Hari ini</th><th>Aksi</th></tr>
    <?php foreach ($petugas as $p): ?>
    <tr>
        <td><?= htmlspecialchars($p['nama']) ?></td>
        <td><?= $p['hadir'] ? "Masuk" : "Libur" ?></td>
        <td>
            <form method="post">
                <input type="hidden" name="halaman" value="data">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button name="aksi" value="hadir">Ganti Masuk/Libur</button>
                <button name="aksi" value="hapus_petugas" onclick="return confirm('Hapus petugas ini?')">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>