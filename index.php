
<?php

require_once 'koneksi.php';

// Menghitung jumlah makanan
$queryMakanan = $pdo->query(
    "SELECT COUNT(*) FROM makanan"
);
$totalMakanan = $queryMakanan->fetchColumn();

// Menghitung jumlah transaksi
$queryPesanan = $pdo->query(
    "SELECT COUNT(*) FROM pesanan"
);
$totalPesanan = $queryPesanan->fetchColumn();

// Menghitung nilai seluruh transaksi
$queryPendapatan = $pdo->query(
    "SELECT COALESCE(SUM(total), 0) FROM pesanan"
);
$totalPendapatan = $queryPendapatan->fetchColumn();

// Mengambil transaksi terbaru
$queryTerbaru = $pdo->query(
    "SELECT * FROM pesanan
     ORDER BY id_pesanan DESC
     LIMIT 5"
);

$dataTerbaru = $queryTerbaru->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard Pemesanan Makanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="index.php">
            🍽️ RESTORAN KITA
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menuNavbar">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
             id="menuNavbar">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="tes_makanan.php">
                        Daftar Makanan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="tambah_makanan.php">
                        Tambah Makanan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pesan.php">
                        Pemesanan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="riwayat.php">
                        Riwayat
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="laporan.php">
                        Laporan
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- DASHBOARD -->

<div class="container mt-5">

    <div class="mb-4">

        <h2 class="dashboard-title">
            Dashboard Admin
        </h2>

        <p class="text-muted">
            Selamat datang di Sistem Pemesanan Makanan.
        </p>

    </div>

    <!-- KARTU STATISTIK -->

    <div class="row g-4">

        <div class="col-md-4">

            <div class="card card-dashboard bg-primary text-white shadow">

                <div class="card-body">

                    <h5>Total Menu Makanan</h5>

                    <h2>
                        <?= $totalMakanan ?>
                    </h2>

                    <p class="mb-0">
                        Menu tersedia di database
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-dashboard bg-success text-white shadow">

                <div class="card-body">

                    <h5>Total Transaksi</h5>

                    <h2>
                        <?= $totalPesanan ?>
                    </h2>

                    <p class="mb-0">
                        Pesanan tercatat
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-dashboard bg-warning text-dark shadow">

                <div class="card-body">

                    <h5>Nilai Seluruh Transaksi</h5>

                    <h3>
                        Rp <?= number_format(
                            $totalPendapatan, 0, ',', '.'
                        ) ?>
                    </h3>

                    <p class="mb-0">
                        Total nilai pesanan tercatat
                    </p>

                </div>

            </div>

        </div>

    </div>

    <!-- MENU CEPAT -->

    <h4 class="mt-5 mb-3 dashboard-title">
        Menu Utama
    </h4>

    <div class="row g-3">

        <div class="col-md-4">

            <div class="card card-menu shadow-sm">

                <div class="card-body text-center">

                    <h2>🍔</h2>

                    <h5>Daftar Makanan</h5>

                    <a href="tes_makanan.php"
                       class="btn btn-custom">
                        Lihat Menu
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-menu shadow-sm">

                <div class="card-body text-center">

                    <h2>➕</h2>

                    <h5>Tambah Makanan</h5>

                    <a href="tambah_makanan.php"
                       class="btn btn-custom">
                        Tambah Menu
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-menu shadow-sm">

                <div class="card-body text-center">

                    <h2>🛒</h2>

                    <h5>Pemesanan</h5>

                    <a href="pesan.php"
                       class="btn btn-custom">
                        Pesan Sekarang
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card card-menu shadow-sm">

                <div class="card-body text-center">

                    <h2>📋</h2>

                    <h5>Riwayat Pesanan</h5>

                    <a href="riwayat.php"
                       class="btn btn-custom">
                        Lihat Riwayat
                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card card-menu shadow-sm">

                <div class="card-body text-center">

                    <h2>📊</h2>

                    <h5>Laporan Transaksi</h5>

                    <a href="laporan.php"
                       class="btn btn-custom">
                        Lihat Laporan
                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- TRANSAKSI TERBARU -->

    <h4 class="mt-5 mb-3 dashboard-title">
        Transaksi Terbaru
    </h4>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped">

                    <thead class="table-dark">

                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if (empty($dataTerbaru)) { ?>

                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada transaksi.
                            </td>
                        </tr>

                    <?php } ?>

                    <?php
                    $no = 1;

                    foreach ($dataTerbaru as $data) {
                    ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td>
                                <?= htmlspecialchars(
                                    $data['nama_pelanggan']
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['tanggal']) ?>
                            </td>

                            <td>
                                Rp <?= number_format(
                                    $data['total'], 0, ',', '.'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['status']) ?>
                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<footer>

    <p class="mb-0">
        Sistem Pemesanan Makanan | UAS Pemrograman Web 2
    </p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
