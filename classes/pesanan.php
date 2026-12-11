
<?php

class Pesanan {

    // Property (Encapsulation)
    private $db;

    // Constructor
    public function __construct($database) {
        $this->db = $database;
    }

    // Method untuk membuat pesanan
    public function buatPesanan($namaPelanggan, $items) {

        if (trim($namaPelanggan) == "") {
            throw new Exception("Nama pelanggan wajib diisi!");
        }

       if (empty($detail)) {
       throw new Exception("Pilih minimal satu makanan!");
       }
        try {

            $this->db->beginTransaction();

            $detail = [];
            $total = 0;

            // Memeriksa makanan dan stok
            foreach ($items as $id => $jumlah) {

                $id = filter_var($id, FILTER_VALIDATE_INT);
                $jumlah = filter_var($jumlah, FILTER_VALIDATE_INT);

                if (!$id || $jumlah === false || $jumlah < 0) {
                throw new Exception("Jumlah pesanan tidak valid!");
                }

                if ($jumlah == 0) {
                continue;
                }

                $sql = "SELECT * FROM makanan
                        WHERE id_makanan = ?
                        FOR UPDATE";

                $query = $this->db->prepare($sql);
                $query->execute([$id]);

                $makanan = $query->fetch(PDO::FETCH_ASSOC);

                if (!$makanan) {
                    throw new Exception("Makanan tidak ditemukan!");
                }

                if ($jumlah > $makanan['stok']) {
                    throw new Exception(
                        "Stok " . $makanan['nama_makanan'] . " tidak cukup!"
                    );
                }

                $subtotal = $makanan['harga'] * $jumlah;
                $total += $subtotal;

                $detail[] = [
                    'id_makanan' => $id,
                    'nama' => $makanan['nama_makanan'],
                    'harga' => $makanan['harga'],
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal
                ];
            }

            // Menyimpan transaksi utama
            $sql = "INSERT INTO pesanan
                    (nama_pelanggan, total, status)
                    VALUES (?, ?, 'Diproses')";

            $query = $this->db->prepare($sql);

            $query->execute([
                $namaPelanggan,
                $total
            ]);

            $idPesanan = $this->db->lastInsertId();

            // Menyimpan detail dan mengurangi stok
            foreach ($detail as $item) {

                $sql = "INSERT INTO detail_pesanan
                        (id_pesanan, id_makanan, jumlah, subtotal)
                        VALUES (?, ?, ?, ?)";

                $query = $this->db->prepare($sql);

                $query->execute([
                    $idPesanan,
                    $item['id_makanan'],
                    $item['jumlah'],
                    $item['subtotal']
                ]);

                $sql = "UPDATE makanan
                        SET stok = stok - ?
                        WHERE id_makanan = ?";

                $query = $this->db->prepare($sql);

                $query->execute([
                    $item['jumlah'],
                    $item['id_makanan']
                ]);
            }

            $this->db->commit();

            return [
                'id_pesanan' => $idPesanan,
                'total' => $total,
                'items' => $detail
            ];

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }
}

?>
