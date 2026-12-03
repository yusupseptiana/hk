<?php
$admin = ($_SESSION['peran'] ?? "") == "admin";
?>
<div class="menu">
    <a href="index.php"<?= $aktif == "jadwal" ? ' class="aktif"' : "" ?>>Jadwal</a>
    <a href="index.php?halaman=rekap"<?= $aktif == "rekap" ? ' class="aktif"' : "" ?>>Rekap Mingguan</a>
    <?php if ($admin): ?>
        <a href="index.php?halaman=data"<?= $aktif == "data" ? ' class="aktif"' : "" ?>>Data Kamar & Petugas</a>
    <?php endif; ?>
    <form method="post" class="pengguna">
        <span><?= htmlspecialchars($_SESSION['nama']) ?> (<?= $_SESSION['peran'] ?>)</span>
        <button name="aksi" value="keluar">Keluar</button>
    </form>
</div>