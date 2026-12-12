
<?php

require_once 'koneksi.php';
require_once 'classes/makanan.php';

$menu = new Makanan($pdo);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("ID makanan tidak valid!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    try {

        $menu->hapusMakanan($id);

        header("Location: tes_makanan.php?pesan=hapus");
        exit;

    } catch (PDOException $e) {

        $pesan = "Makanan tidak dapat dihapus karena sudah digunakan dalam transaksi.";

    }

} else {

    $pesan = "";
}

$data = $menu->cariMakanan($id);

if (!$data) {
    die("Makanan tidak ditemukan!");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hapus Makanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <h3>Konfirmasi Hapus Makanan</h3>

        <?php if ($pesan != "") { ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php } ?>

        <p>
            Apakah kamu yakin ingin menghapus
            <strong><?= htmlspecialchars($data['nama_makanan']) ?></strong>?
        </p>

        <form method="POST">

            <button type="submit" class="btn btn-danger">
                Ya, Hapus
            </button>

            <a href="tes_makanan.php" class="btn btn-secondary">
                Batal
            </a>

        </form>

    </div>

</div>

</body>
</html>
