<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<title>Rekap Mingguan</title>
</head>
<body>
<h1>Rekap Mingguan</h1>
<?php $aktif = "rekap"; include __DIR__ . "/menu.php"; ?>
<hr>

<div class="navminggu">
    <a href="index.php?halaman=rekap&minggu=<?= $sebelum ?>">&laquo; Minggu sebelumnya</a>
    <a href="index.php?halaman=rekap&minggu=<?= $sesudah ?>">Minggu berikutnya &raquo;</a>
    <?php if ($senin != $mingguIni): ?>
        <a href="index.php?halaman=rekap">Minggu ini</a>
    <?php endif; ?>
    <form method="get">
        <input type="hidden" name="halaman" value="rekap">
        <input type="date" name="minggu" value="<?= $senin ?>" required>
        <button type="submit">Lihat</button>
    </form>
</div>

<h3>Minggu <?= date("d-m-Y", strtotime($senin)) ?> s/d <?= date("d-m-Y", strtotime($akhir)) ?>
    <?= $senin == $mingguIni ? "(minggu ini)" : "" ?></h3>

<?php if ($total == 0): ?>
    <p>Belum ada jadwal pada minggu ini.</p>
<?php else: ?>
    <p>Tugas terjadwal: <b><?= $total ?></b> | Selesai: <b><?= $selesai ?></b> |
       Belum selesai: <b><?= $total - $selesai ?></b> | Capaian: <b><?= $persen ?>%</b></p>

    <h3>Per petugas</h3>
    <table>
        <tr><th>Petugas</th><th>Jumlah kamar</th><th>Selesai</th><th>Belum selesai</th></tr>
        <?php foreach ($perPetugas as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['nama']) ?></td>
            <td><?= $p['jumlah'] ?></td>
            <td><?= $p['selesai'] ?></td>
            <td><?= $p['jumlah'] - $p['selesai'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h3>Rincian tugas</h3>
    <?php $namaHari = [1 => "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"]; ?>
    <table>
        <tr><th>Hari</th><th>Petugas</th><th>Kamar</th><th>Tipe</th><th>Status</th></tr>
        <?php foreach ($tugas as $t): ?>
        <tr>
            <td><?= $namaHari[date("N", strtotime($t['tanggal']))] ?>, <?= date("d-m", strtotime($t['tanggal'])) ?></td>
            <td><?= htmlspecialchars($t['nama']) ?></td>
            <td><?= htmlspecialchars($t['nomor']) ?></td>
            <td><?= $t['tipe'] ?></td>
            <td>
                <?php if ($t['selesai']): ?>
                    <span class="lencana selesai">Selesai</span>
                <?php else: ?>
                    <span class="lencana belum">Belum selesai</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php if ($ditunda): ?>
    <p>Diundur ke minggu depan atas permintaan tenant: <b><?= htmlspecialchars(implode(", ", $ditunda)) ?></b></p>
<?php endif; ?>
</body>
</html>
