
<?php

require_once 'koneksi.php';

// Mengambil tanggal filter
$tanggal = $_GET['tanggal'] ?? '';

// Validasi tanggal
if ($tanggal !== '') {
    $formatTanggal = DateTime::createFromFormat('!Y-m-d', $tanggal);

    if (!$formatTanggal || $formatTanggal->format('Y-m-d') !== $tanggal) {
        die("Format tanggal tidak valid!");
    }
}

// Query riwayat pesanan
$sql = "SELECT
            p.id_pesanan,
            p.nama_pelanggan,
            p.tanggal,
            p.total,
            p.status,
            dp.jumlah,
            dp.subtotal,
            m.nama_makanan

        FROM pesanan p

        LEFT JOIN detail_pesanan dp
        ON p.id_pesanan = dp.id_pesanan

        LEFT JOIN makanan m
        ON dp.id_makanan = m.id_makanan";

$params = [];

if ($tanggal !== '') {
    $sql .= " WHERE DATE(p.tanggal) = :tanggal";
    $params['tanggal'] = $tanggal;
}

$sql .= " ORDER BY p.tanggal DESC, p.id_pesanan DESC";

$query = $pdo->prepare($sql);
$query->execute($params);

$rows = $query->fetchAll(PDO::FETCH_ASSOC);

// Mengelompokkan rincian berdasarkan pesanan
$riwayat = [];

foreach ($rows as $row) {

    $id = $row['id_pesanan'];

    if (!isset($riwayat[$id])) {

        $riwayat[$id] = [
            'nama' => $row['nama_pelanggan'],
            'tanggal' => $row['tanggal'],
            'total' => $row['total'],
            'status' => $row['status'],
            'items' => []
        ];
    }

    if ($row['nama_makanan'] !== null) {

        $riwayat[$id]['items'][] = [
            'nama' => $row['nama_makanan'],
            'jumlah' => $row['jumlah'],
            'subtotal' => $row['subtotal']
        ];
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Pesanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <h2 class="text-center mb-4">
        RIWAYAT PESANAN
    </h2>

    <div class="card shadow">

        <div class="card-body">

            <form method="GET" class="row g-3 mb-4">

                <div class="col-md-8">

                    <label class="form-label">
                        Cari Berdasarkan Tanggal
                    </label>

                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="<?= htmlspecialchars($tanggal) ?>">

                </div>

                <div class="col-md-4 d-flex align-items-end">

                    <button class="btn btn-primary me-2">
                        Cari
                    </button>

                    <a href="riwayat.php"
                       class="btn btn-secondary">
                        Reset
                    </a>

                </div>

            </form>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">

                        <tr>
                            <th>No</th>
                            <th>No Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Rincian Pesanan</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if (empty($riwayat)) { ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada riwayat pesanan.
                            </td>
                        </tr>

                    <?php } ?>

                    <?php
                    $no = 1;

                    foreach ($riwayat as $id => $data) {
                    ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td>#<?= $id ?></td>

                            <td>
                                <?= htmlspecialchars($data['nama']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['tanggal']) ?>
                            </td>

                            <td>

                                <?php foreach ($data['items'] as $item) { ?>

                                    <?= htmlspecialchars($item['nama']) ?>
                                    (<?= $item['jumlah'] ?>)
                                    <br>

                                <?php } ?>

                            </td>

                            <td>
                                Rp <?= number_format(
                                    $data['total'], 0, ',', '.'
                                ) ?>
                            </td>

                            <td>
                                <span class="badge bg-success">
                                    <?= htmlspecialchars($data['status']) ?>
                                </span>
                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <a href="index.php" class="btn btn-secondary mt-3">
        Kembali ke Beranda
    </a>

</div>

</body>
</html>
