<?php

class Transaction {

    private $conn;
    private $table = "transactions";

    public function __construct($db) {
        $this->conn = $db;
    }

    // tambah transaksi
    public function tambahTransaksi($product_id, $jumlah) {

        // ambil stok produk
        $cekQuery = "SELECT stok FROM products
                     WHERE id = :id";

        $cekStmt = $this->conn->prepare($cekQuery);

        $cekStmt->bindParam(":id", $product_id);

        $cekStmt->execute();

        $data = $cekStmt->fetch(PDO::FETCH_ASSOC);

        $stokSekarang = $data['stok'];

        // validasi stok
        if($jumlah > $stokSekarang){

            echo "Stok tidak cukup";

            return false;
        }

        // kurangi stok
        $stokBaru = $stokSekarang - $jumlah;

        // update stok produk
        $updateQuery = "UPDATE products
                        SET stok = :stok
                        WHERE id = :id";

        $updateStmt = $this->conn->prepare($updateQuery);

        $updateStmt->bindParam(":stok", $stokBaru);
        $updateStmt->bindParam(":id", $product_id);

        $updateStmt->execute();

        // simpan transaksi
        $query = "INSERT INTO " . $this->table . "
                  (product_id, jumlah)
                  VALUES
                  (:product_id, :jumlah)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":product_id", $product_id);
        $stmt->bindParam(":jumlah", $jumlah);

        return $stmt->execute();
    }

    // tampil transaksi
    public function tampilTransaksi() {

        $query = "SELECT transactions.id,
                         products.nama_produk,
                         transactions.jumlah,
                         transactions.tanggal
                  FROM transactions
                  JOIN products
                  ON transactions.product_id = products.id
                  ORDER BY transactions.id DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt;
    }
}
?>