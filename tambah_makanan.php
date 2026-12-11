
<?php

require_once 'koneksi.php';
require_once 'classes/makanan.php';

$menu = new Makanan($pdo);

$pesan = "";
$jenisPesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST['nama_makanan']);
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // Validasi 1: Nama makanan
    if ($nama == "") {

        $pesan = "Nama makanan wajib diisi!";
        $jenisPesan = "danger";

    // Validasi 2: Harga dan stok
    } elseif (!is_numeric($harga) || $harga <= 0 ||
              !ctype_digit($stok) || $stok <= 0) {

        $pesan = "Harga dan stok harus berupa angka positif!";
        $jenisPesan = "danger";

    } else {

        // Validasi 3: Kategori
        switch ($kategori) {

            case "Makanan":
            case "Minuman":

                $berhasil = $menu->tambahMakanan(
                    $nama,
                    $kategori,
                    $harga,
                    $stok
                );

                if ($berhasil) {
                    $pesan = "Makanan berhasil ditambahkan!";
                    $jenisPesan = "success";
                } else {
                    $pesan = "Gagal menambahkan makanan!";
                    $jenisPesan = "danger";
                }

                break;

            default:
                $pesan = "Kategori tidak valid!";
                $jenisPesan = "danger";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Makanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="text-center mb-4">
            Tambah Menu Makanan
        </h2>

        <?php if ($pesan != "") { ?>

            <div class="alert alert-<?= $jenisPesan ?>">
                <?= htmlspecialchars($pesan) ?>
            </div>

        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Nama Makanan</label>

                <input type="text"
                       name="nama_makanan"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>

                <select name="kategori" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>

                <input type="number"
                       name="harga"
                       class="form-control"
                       min="1"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>

                <input type="number"
                       name="stok"
                       class="form-control"
                       min="1"
                       required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Simpan Makanan
            </button>

            <a href="tes_makanan.php"
               class="btn btn-secondary w-100 mt-2">
                Kembali ke Daftar Makanan
            </a>

        </form>

    </div>

</div>

</body>
</html>
