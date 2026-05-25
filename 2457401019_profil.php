<?php
/*
 * NIM   : 2457401019
 * Nama  : Hilman Nawawi
 * Kelas : MI24
 */

$nim = "";
$nama = "";
$kelas = "";
$email = "";
$nomor_hp = "";
$sudah_submit = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $email = $_POST['email'];
    $nomor_hp = $_POST['nomor_hp'];
    $sudah_submit = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Profil - UTS PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="navbar">
        <a href="index.php">Beranda</a>
        <a href="2457401019_login.php">Form Login</a>
        <a href="2457401019_loop.php">Form Loop</a>
        <a href="2457401019_profil.php" class="active">Form Profil</a>
    </div>

    <div class="container">
        <div class="form-box">
            <h2>👤 Form Profil</h2>

            <form method="POST" action="">

                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim" placeholder="Masukkan NIM" value="<?php echo htmlspecialchars($nim); ?>">
                </div>

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" value="<?php echo htmlspecialchars($nama); ?>">
                </div>

                <div class="form-group">
                    <label for="kelas">Kelas</label>
                    <input type="text" id="kelas" name="kelas" placeholder="Contoh: MI24" value="<?php echo htmlspecialchars($kelas); ?>">
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="text" id="email" name="email" placeholder="Contoh: hilman@email.com" value="<?php echo htmlspecialchars($email); ?>">
                </div>

                <div class="form-group">
                    <label for="nomor_hp">Nomor HP</label>
                    <input type="text" id="nomor_hp" name="nomor_hp" placeholder="Contoh: 08xxxxxxxxxx" value="<?php echo htmlspecialchars($nomor_hp); ?>">
                </div>

                <button type="submit" class="btn-green">Simpan Data</button>

            </form>

            <?php if ($sudah_submit == true) { ?>
                <table>
                    <thead>
                        <tr>
                            <th>Keterangan</th>
                            <th>Isi Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>NIM</td>
                            <td><?php echo htmlspecialchars($nim); ?></td>
                        </tr>
                        <tr>
                            <td>Nama</td>
                            <td><?php echo htmlspecialchars($nama); ?></td>
                        </tr>
                        <tr>
                            <td>Kelas</td>
                            <td><?php echo htmlspecialchars($kelas); ?></td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td><?php echo htmlspecialchars($email); ?></td>
                        </tr>
                        <tr>
                            <td>Nomor HP</td>
                            <td><?php echo htmlspecialchars($nomor_hp); ?></td>
                        </tr>
                    </tbody>
                </table>

                <p class="footer">Dibuat oleh : Hilman Nawawi (2457401019)</p>
            <?php } ?>

        </div>
    </div>

</body>
</html>
