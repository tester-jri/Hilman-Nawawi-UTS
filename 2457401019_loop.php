<?php
/*
 * NIM   : 2457401019
 * Nama  : Hilman Nawawi
 * Kelas : MI24
 */

$teks = "";
$jumlah = 1;
$sudah_submit = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $teks = $_POST['teks'];
    $jumlah = (int)$_POST['jumlah'];
    $sudah_submit = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Loop - UTS PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="navbar">
        <a href="index.php">Beranda</a>
        <a href="2457401019_login.php">Form Login</a>
        <a href="2457401019_loop.php" class="active">Form Loop</a>
        <a href="2457401019_profil.php">Form Profil</a>
    </div>

    <div class="container">
        <div class="form-box">
            <h2>🔁 Form Perulangan</h2>

            <form method="POST" action="">

                <div class="form-group">
                    <label for="teks">Teks yang Diulang</label>
                    <input type="text" id="teks" name="teks" placeholder="Contoh: Halo Dunia" value="<?php echo htmlspecialchars($teks); ?>">
                </div>

                <div class="form-group">
                    <label for="jumlah">Jumlah Perulangan</label>
                    <input type="number" id="jumlah" name="jumlah" min="1" value="<?php echo $jumlah; ?>">
                </div>

                <button type="submit" class="btn-green">Cetak Sekarang</button>

            </form>

            <?php if ($sudah_submit == true && $teks != '') { ?>
                <div class="hasil-loop">
                    <?php
                    $i = 1;
                    while ($i <= $jumlah) {
                        echo '<p><span class="nomor">' . $i . '.</span> ' . htmlspecialchars($teks) . ' (Hilman Nawawi)</p>';
                        $i++;
                    }
                    ?>
                </div>
            <?php } ?>

        </div>
    </div>

</body>
</html>
