<?php

class Product {

    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAllProducts() {

        $query = "SELECT * FROM products ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Kategori: 'iphone' (merek Apple/iPhone) atau 'android' (selain itu)
    public function getByCategory($kategori) {

        $apple = "(LOWER(merek) LIKE '%apple%' OR LOWER(merek) LIKE '%iphone%')";

        $where = $kategori === 'iphone' ? $apple : "NOT $apple";

        $stmt = $this->conn->prepare(
            "SELECT * FROM products WHERE $where ORDER BY created_at DESC"
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStats() {

        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total, COALESCE(SUM(stok), 0) AS total_stok,
                    COALESCE(SUM(stok <= 2), 0) AS stok_menipis
             FROM products"
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getProductById($id) {

        $query = "SELECT * FROM products WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function deleteProduct($id) {

        $query = "DELETE FROM products WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function createProduct($data) {

        $query = "INSERT INTO products
                (nama_produk, merek, harga, stok, kondisi, warna, ram, memori_internal, deskripsi, foto)
                VALUES
                (:nama_produk, :merek, :harga, :stok, :kondisi, :warna, :ram, :memori_internal, :deskripsi, :foto)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':nama_produk' => $data['nama_produk'],
            ':merek' => $data['merek'],
            ':harga' => $data['harga'],
            ':stok' => $data['stok'],
            ':kondisi' => $data['kondisi'],
            ':warna' => $data['warna'],
            ':ram' => $data['ram'],
            ':memori_internal' => $data['memori_internal'],
            ':deskripsi' => $data['deskripsi'],
            ':foto' => $data['foto']
        ]);
    }

    public function updateProduct($id, $data) {

        $query = "UPDATE products SET
                nama_produk = :nama_produk,
                merek = :merek,
                harga = :harga,
                stok = :stok,
                kondisi = :kondisi,
                warna = :warna,
                ram = :ram,
                memori_internal = :memori_internal,
                deskripsi = :deskripsi,
                foto = :foto
                WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':nama_produk' => $data['nama_produk'],
            ':merek' => $data['merek'],
            ':harga' => $data['harga'],
            ':stok' => $data['stok'],
            ':kondisi' => $data['kondisi'],
            ':warna' => $data['warna'],
            ':ram' => $data['ram'],
            ':memori_internal' => $data['memori_internal'],
            ':deskripsi' => $data['deskripsi'],
            ':foto' => $data['foto'],
            ':id' => $id
        ]);
    }

    



}
