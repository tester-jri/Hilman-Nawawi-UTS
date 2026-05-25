<?php
/*
 * NIM   : 2457401019
 * Nama  : Hilman Nawawi
 * Kelas : MI24
 */

$pesan = "";
$status = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == '2457401019' && $password == '1024') {
        $pesan = "Login Berhasil! Selamat datang.";
        $status = "berhasil";
    } else {
        $pesan = "Username atau Password salah!";
        $status = "gagal";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Login - UTS PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="navbar">
        <a href="index.php">Beranda</a>
        <a href="2457401019_login.php" class="active">Form Login</a>
        <a href="2457401019_loop.php">Form Loop</a>
        <a href="2457401019_profil.php">Form Profil</a>
    </div>

    <div class="container">
        <div class="form-box">
            <h2>🔐 Form Login</h2>

            <form method="POST" action="">

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username kamu">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password kamu">
                </div>

                <button type="submit" class="btn-login">Masuk</button>

                <?php if ($status == 'berhasil') { ?>
                    <p class="pesan-berhasil">✅ <?php echo $pesan; ?></p>
                <?php } ?>

                <?php if ($status == 'gagal') { ?>
                    <p class="pesan-gagal">❌ <?php echo $pesan; ?></p>
                <?php } ?>

            </form>
        </div>
    </div>

</body>
</html>
