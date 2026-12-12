
<?php

require_once 'koneksi.php';
require_once 'classes/makanan.php';

$menu = new Makanan($pdo);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("ID makanan tidak valid!");
}

$data = $menu->cariMakanan($id);

if (!$data) {
    die("Makanan tidak ditemukan!");
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST['nama_makanan'] ?? '');
    $kategori = $_POST['kategori'] ?? '';
    $harga = $_POST['harga'] ?? '';
    $stok = $_POST['stok'] ?? '';

    if ($nama == "") {

        $pesan = "Nama makanan wajib diisi!";

    } elseif (
        !in_array($kategori, ['Makanan', 'Minuman'], true) ||
        !ctype_digit((string)$harga) ||
        (int)$harga <= 0 ||
        !ctype_digit((string)$stok) ||
        (int)$stok < 0
    ) {

        $pesan = "Data makanan tidak valid!";

    } else {

        if ($menu->editMakanan(
            $id, $nama, $kategori, $harga, $stok
        )) {

            header("Location: tes_makanan.php?pesan=edit");
            exit;

        } else {

            $pesan = "Gagal mengubah makanan!";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Makanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-4">Edit Data Makanan</h2>

        <?php if ($pesan != "") { ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php } ?>

        <form method="POST">

            <label class="form-label">Nama Makanan</label>
            <input type="text"
                   name="nama_makanan"
                   class="form-control mb-3"
                   value="<?= htmlspecialchars($data['nama_makanan']) ?>"
                   required>

            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select mb-3" required>
                <option value="Makanan"
                    <?= $data['kategori'] == 'Makanan' ? 'selected' : '' ?>>
                    Makanan
                </option>

                <option value="Minuman"
                    <?= $data['kategori'] == 'Minuman' ? 'selected' : '' ?>>
                    Minuman
                </option>
            </select>

            <label class="form-label">Harga</label>
            <input type="number"
                   name="harga"
                   class="form-control mb-3"
                   min="1"
                   value="<?= htmlspecialchars((string)$data['harga']) ?>"
                   required>

            <label class="form-label">Stok</label>
            <input type="number"
                   name="stok"
                   class="form-control mb-3"
                   min="0"
                   value="<?= htmlspecialchars((string)$data['stok']) ?>"
                   required>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="tes_makanan.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

</body>
</html>
