
<?php

class Makanan {

    // Property
    private $db;

    // Constructor
    public function __construct($database) {
        $this->db = $database;
    }

    // Method 1: Menampilkan semua makanan
    public function tampilkanSemua() {

        $sql = "SELECT * FROM makanan ORDER BY id_makanan DESC";

        $query = $this->db->query($sql);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    // Method 2: Menambahkan makanan
    public function tambahMakanan($nama, $kategori, $harga, $stok) {

        $sql = "INSERT INTO makanan
                (nama_makanan, kategori, harga, stok)
                VALUES (?, ?, ?, ?)";

        $query = $this->db->prepare($sql);

        return $query->execute([
            $nama,
            $kategori,
            $harga,
            $stok
        ]);
    }

    // Method 3: Mengambil makanan berdasarkan ID
    public function cariMakanan($id) {

        $sql = "SELECT * FROM makanan
                WHERE id_makanan = ?";

        $query = $this->db->prepare($sql);

        $query->execute([$id]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    // Method 4: Mengubah data makanan
    public function editMakanan($id, $nama, $kategori, $harga, $stok) {

        $sql = "UPDATE makanan
                SET nama_makanan = ?,
                    kategori = ?,
                    harga = ?,
                    stok = ?
                WHERE id_makanan = ?";

        $query = $this->db->prepare($sql);

        return $query->execute([
            $nama,
            $kategori,
            $harga,
            $stok,
            $id
        ]);
    }

    // Method 5: Menghapus makanan
    public function hapusMakanan($id) {

        $sql = "DELETE FROM makanan
                WHERE id_makanan = ?";

        $query = $this->db->prepare($sql);

        return $query->execute([$id]);
    }


}

?>
