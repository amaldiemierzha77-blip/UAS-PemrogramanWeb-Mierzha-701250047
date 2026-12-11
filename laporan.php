
<?php

require_once 'koneksi.php';

// Filter tanggal
$tanggal = $_GET['tanggal'] ?? '';

if ($tanggal !== '') {

    $formatTanggal = DateTime::createFromFormat('!Y-m-d', $tanggal);

    if (!$formatTanggal || $formatTanggal->format('Y-m-d') !== $tanggal) {
        die("Format tanggal tidak valid!");
    }
}

// Membuat kondisi pencarian
$where = "";
$params = [];

if ($tanggal !== '') {
    $where = " WHERE DATE(tanggal) = :tanggal";
    $params['tanggal'] = $tanggal;
}

// Menghitung jumlah transaksi dan pendapatan
$sql = "SELECT
            COUNT(*) AS jumlah_transaksi,
            COALESCE(SUM(total), 0) AS total_pendapatan
        FROM pesanan" . $where;

$query = $pdo->prepare($sql);
$query->execute($params);

$laporan = $query->fetch(PDO::FETCH_ASSOC);

// Menghitung jumlah makanan terjual
$sqlBarang = "SELECT
                COALESCE(SUM(dp.jumlah), 0) AS total_makanan
              FROM detail_pesanan dp
              INNER JOIN pesanan p
              ON dp.id_pesanan = p.id_pesanan";

if ($tanggal !== '') {
    $sqlBarang .= " WHERE DATE(p.tanggal) = :tanggal";
}

$queryBarang = $pdo->prepare($sqlBarang);
$queryBarang->execute($params);

$barang = $queryBarang->fetch(PDO::FETCH_ASSOC);

// Mengambil daftar transaksi
$sqlDetail = "SELECT * FROM pesanan" . $where;
$sqlDetail .= " ORDER BY tanggal DESC";

$queryDetail = $pdo->prepare($sqlDetail);
$queryDetail->execute($params);

$transaksi = $queryDetail->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Transaksi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <h2 class="text-center mb-4">
        LAPORAN TRANSAKSI
    </h2>

    <!-- Filter tanggal -->

    <form method="GET" class="row g-2 mb-4">

        <div class="col-md-8">

            <label class="form-label">
                Pilih Tanggal Laporan
            </label>

            <input type="date"
                   name="tanggal"
                   class="form-control"
                   value="<?= htmlspecialchars($tanggal) ?>">

        </div>

        <div class="col-md-4 d-flex align-items-end">

            <button class="btn btn-primary me-2">
                Tampilkan
            </button>

            <a href="laporan.php"
               class="btn btn-secondary">
                Reset
            </a>

        </div>

    </form>

    <!-- Ringkasan laporan -->

    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <div class="card bg-primary text-white shadow">

                <div class="card-body">

                    <h5>Jumlah Transaksi</h5>

                    <h2>
                        <?= $laporan['jumlah_transaksi'] ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card bg-success text-white shadow">

                <div class="card-body">

                    <h5>Total Pendapatan</h5>

                    <h3>
                        Rp <?= number_format(
                            $laporan['total_pendapatan'], 0, ',', '.'
                        ) ?>
                    </h3>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card bg-warning text-dark shadow">

                <div class="card-body">

                    <h5>Makanan Terjual</h5>

                    <h2>
                        <?= $barang['total_makanan'] ?>
                    </h2>

                </div>

            </div>

        </div>

    </div>

    <!-- Tabel laporan -->

    <div class="card shadow">

        <div class="card-body">

            <h4 class="mb-3">Detail Transaksi</h4>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">

                        <tr>
                            <th>No</th>
                            <th>ID Pesanan</th>
                            <th>Nama Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total Pembayaran</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if (empty($transaksi)) { ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada transaksi.
                            </td>
                        </tr>

                    <?php } ?>

                    <?php
                    $no = 1;

                    foreach ($transaksi as $data) {
                    ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td>
                                #<?= $data['id_pesanan'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['nama_pelanggan']) ?>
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

    <button onclick="window.print()"
            class="btn btn-success mt-3">

        Cetak Laporan

    </button>

    <a href="index.php"
       class="btn btn-secondary mt-3">

        Kembali ke Beranda

    </a>

</div>

</body>
</html>
