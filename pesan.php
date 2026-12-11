
<?php

require_once 'koneksi.php';
require_once 'classes/makanan.php';
require_once 'classes/Pesanan.php';

// Membuat Object
$menu = new Makanan($pdo);
$pesanan = new Pesanan($pdo);

// Mengambil daftar makanan
$dataMakanan = $menu->tampilkanSemua();

$hasil = null;
$pesanError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $namaPelanggan = trim($_POST['nama_pelanggan'] ?? '');
    $jumlahPesanan = $_POST['jumlah'] ?? [];

    try {

        if (!is_array($jumlahPesanan)) {
            throw new Exception("Data pesanan tidak valid!");
        }

        // Memanggil method buatPesanan
        $hasil = $pesanan->buatPesanan(
            $namaPelanggan,
            $jumlahPesanan
        );

        // Memuat ulang stok setelah transaksi
        $dataMakanan = $menu->tampilkanSemua();

    } catch (Throwable $e) {

        $pesanError = $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Pemesanan Makanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white text-center">
            <h2>SISTEM PEMESANAN MAKANAN</h2>
            <p class="mb-0">Silakan pilih menu makanan Anda</p>
        </div>

        <div class="card-body">

            <?php if ($pesanError != "") { ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesanError) ?>
                </div>

            <?php } ?>

            <form method="POST">

                <div class="mb-4">

                    <label class="form-label">
                        Nama Pelanggan
                    </label>

                    <input type="text"
                           name="nama_pelanggan"
                           class="form-control"
                           placeholder="Masukkan nama pelanggan"
                           required>

                </div>

                <h4 class="mb-3">Daftar Menu Makanan</h4>

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead class="table-dark">

                            <tr>
                                <th>No</th>
                                <th>Nama Makanan</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Jumlah Pesan</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php
                            $no = 1;

                            foreach ($dataMakanan as $makanan) {
                            ?>

                            <tr>

                                <td><?= $no++ ?></td>

                                <td>
                                    <?= htmlspecialchars($makanan['nama_makanan']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($makanan['kategori']) ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        $makanan['harga'], 0, ',', '.'
                                    ) ?>
                                </td>

                                <td>
                                    <?= $makanan['stok'] ?>
                                </td>

                                <td>

                                    <input type="number"
                                           name="jumlah[<?= $makanan['id_makanan'] ?>]"
                                           class="form-control"
                                           min="0"
                                           max="<?= $makanan['stok'] ?>"
                                           value="0"
                                           <?= $makanan['stok'] <= 0 ? 'disabled' : '' ?>>

                                </td>

                            </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

                <button type="submit"
                        class="btn btn-primary w-100 mt-3">

                    Proses Pemesanan

                </button>

            </form>

            <?php if ($hasil) { ?>

                <div class="alert alert-success mt-4">

                    <h4>Pesanan Berhasil!</h4>

                    Nomor Pesanan:
                    #<?= htmlspecialchars((string)$hasil['id_pesanan']) ?>

                    <hr>

                    <h5>Struk Pemesanan</h5>

                    <table class="table table-bordered">

                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($hasil['items'] as $item) { ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($item['nama']) ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        $item['harga'], 0, ',', '.'
                                    ) ?>
                                </td>

                                <td>
                                    <?= $item['jumlah'] ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        $item['subtotal'], 0, ',', '.'
                                    ) ?>
                                </td>

                            </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                    <h4 class="text-end">

                        Total Pembayaran:
                        Rp <?= number_format(
                            $hasil['total'], 0, ',', '.'
                        ) ?>

                    </h4>

                    <p class="mb-0">
                        Status: Diproses
                    </p>

                </div>

            <?php } ?>

            <a href="index.php"
               class="btn btn-secondary mt-3">

                Kembali ke Beranda

            </a>

        </div>

    </div>

</div>

</body>
</html>
