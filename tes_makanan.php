
<?php

require_once 'koneksi.php';
require_once 'classes/makanan.php';

// Membuat Object
$menu = new Makanan($pdo);

// Memanggil Method
$dataMakanan = $menu->tampilkanSemua();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Makanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Daftar Menu Makanan</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Makanan</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php
        $no = 1;

        foreach ($dataMakanan as $makanan) {
        ?>

            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($makanan['nama_makanan']); ?></td>
                <td><?= htmlspecialchars($makanan['kategori']); ?></td>
                <td>Rp <?= number_format($makanan['harga'], 0, ',', '.'); ?></td>
                <td><?= $makanan['stok']; ?></td>
                <td>
    <a href="edit_makanan.php?id=<?= $makanan['id_makanan'] ?>"
       class="btn btn-warning btn-sm">
        Edit
    </a>

    <a href="hapus_makanan.php?id=<?= $makanan['id_makanan'] ?>"
       class="btn btn-danger btn-sm">
        Hapus
    </a>
</td>
            </tr>

        <?php } ?>

        </tbody>
    </table>

</div>

</body>
</html>
