<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<title>Login - Jadwal Bersih Kamar</title>
</head>
<body>
<div class="kotak-login">
    <h1>Jadwal Bersih Kamar</h1>
    <p>Demo admin <br>
    - username: admin, <br>
    - password: admin123</p>

    <?php if (!empty($pesanOk)): ?>
        <p class="pesan"><?= htmlspecialchars($pesanOk) ?></p>
    <?php endif; ?>
    <?php if ($pesan != ""): ?>
        <p class="galat"><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Username</label>
        <input type="text" name="username" required autofocus>
        <label>Password</label>
        <input type="password" name="password" required>
        <button name="aksi" value="masuk">Masuk</button>
    </form>
    <p class="tautan-bawah">Petugas housekeeping baru? <a href="index.php?halaman=daftar">Daftar di sini</a></p>
</div>
</body>
</html>
