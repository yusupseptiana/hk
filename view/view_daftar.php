<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<title>Daftar - Jadwal Bersih Kamar</title>
</head>
<body>
<div class="kotak-login">
    <h1>Daftar Housekeeping</h1>
    <p>Akun baru otomatis menjadi petugas housekeeping.</p>

    <?php if ($pesan != ""): ?>
        <p class="galat"><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Nama lengkap</label>
        <input type="text" name="nama" maxlength="50" value="<?= htmlspecialchars($lama['nama'] ?? "") ?>" required autofocus>
        <label>Username</label>
        <input type="text" name="username" maxlength="30" value="<?= htmlspecialchars($lama['username'] ?? "") ?>" required>
        <label>Password (minimal 6 karakter)</label>
        <input type="password" name="password" required>
        <label>Ulangi password</label>
        <input type="password" name="ulang" required>
        <button name="aksi" value="daftar">Daftar</button>
    </form>
    <p class="tautan-bawah">Sudah punya akun? <a href="index.php">Masuk</a></p>
</div>
</body>
</html>
