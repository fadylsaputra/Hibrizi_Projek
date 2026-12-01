<?php

class Banner {

    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getActiveBanners() {

        $query = "SELECT * FROM banners
                  WHERE status = 'Aktif'
                  AND (mulai_tampil IS NULL OR mulai_tampil <= NOW())
                  AND (selesai_tampil IS NULL OR selesai_tampil >= NOW())
                  ORDER BY urutan ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}