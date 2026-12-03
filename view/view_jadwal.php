<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Jadwal Bersih Kamar</title><link rel="stylesheet" href="style.css">
</head>
<body>
<?php $admin = ($_SESSION['peran'] ?? "") == "admin"; ?>
<h1>Jadwal Bersih Kamar</h1>
<?php $aktif = "jadwal"; include __DIR__ . "/menu.php"; ?>
<hr>
<p class="pesan"><?= htmlspecialchars($pesan) ?></p>

<?php if ($admin): ?>
<form method="post">
    <button name="aksi" value="susun">Susun Jadwal Minggu Ini</button>
</form>
<?php endif; ?>
<p>Minggu <?= date("d-m-Y", strtotime($senin)) ?> s/d <?= date("d-m-Y", strtotime($akhir)) ?>,
   selesai <?= $selesai ?> dari <?= count($daftar) ?> kamar.</p>

<?php $namaHari = [1 => "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"]; ?>
<table>
    <tr><th>Hari</th><th>Petugas</th><th>Kamar</th><th>Tipe</th><th>Keterangan</th></tr>
    <?php foreach ($daftar as $k): ?>
    <tr>
        <td>
            <?php if ($k['tanggal']): ?>
                <?= $namaHari[date("N", strtotime($k['tanggal']))] ?>, <?= date("d-m", strtotime($k['tanggal'])) ?>
            <?php else: ?>
                -
            <?php endif; ?>
        </td>
        <td>
            <select name="petugas_id" form="f<?= $k['id'] ?>">
                <option value="0">- belum dipilih -</option>
                <?php foreach ($petugas as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= $p['id'] == $k['petugas_id'] ? "selected" : "" ?>>
                        <?= htmlspecialchars($p['nama']) ?><?= $p['hadir'] ? "" : " (libur)" ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
        <td><?= htmlspecialchars($k['nomor']) ?></td>
        <td><?= $k['tipe'] ?></td>
        <td>
            <form method="post" id="f<?= $k['id'] ?>">
                <input type="hidden" name="kamar_id" value="<?= $k['id'] ?>">
                <select name="keterangan">
                    <?php if ($k['keterangan'] == "belum_perlu"): ?>
                        <option value="belum_perlu" selected>Belum perlu dibersihkan</option>
                    <?php endif; ?>
                    <option value="belum" <?= $k['keterangan'] == "belum" ? "selected" : "" ?>>Belum dibersihkan</option>
                    <option value="selesai" <?= $k['keterangan'] == "selesai" ? "selected" : "" ?>>Selesai</option>
                    <?php if ($k['status'] == "terisi"): ?>
                        <option value="tunda" <?= $k['keterangan'] == "tunda" ? "selected" : "" ?>>Diundur ke minggu depan</option>
                    <?php endif; ?>
                </select>
                <button name="aksi" value="keterangan">Simpan</button>
                <?php if ($k['jumlah_tunda'] >= 2): ?><b>ingatkan tenant</b><?php endif; ?>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>