<?php

class Product {

    private $conn;
    private $table = "products";

    public function __construct($db) {
        $this->conn = $db;
    }

    // tambah produk
    public function tambahProduk($nama, $jenis, $harga, $stok) {

        // validasi stok
        if($stok < 0){
            echo "Stok tidak boleh negatif";
            return false;
        }

        $query = "INSERT INTO " . $this->table . "
                  (nama_produk, jenis_produk, harga, stok)
                  VALUES
                  (:nama, :jenis, :harga, :stok)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":jenis", $jenis);
        $stmt->bindParam(":harga", $harga);
        $stmt->bindParam(":stok", $stok);

        return $stmt->execute();
    }

    // tampil produk
    public function tampilProduk() {

        $query = "SELECT * FROM " . $this->table;

        $stmt = $this->conn->prepare($query);

        $stmt->execute();

        return $stmt;
    }

    // ambil produk berdasarkan id
    public function getProdukById($id){

        $query = "SELECT * FROM " . $this->table . "
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        $stmt->execute();

        return $stmt;
    }

    // update produk
    public function updateProduk($id, $nama, $jenis, $harga, $stok){

        // validasi stok negatif
        if($stok < 0){
            echo "Stok tidak boleh negatif";
            return false;
        }

        $query = "UPDATE " . $this->table . "
                  SET nama_produk = :nama,
                      jenis_produk = :jenis,
                      harga = :harga,
                      stok = :stok
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":jenis", $jenis);
        $stmt->bindParam(":harga", $harga);
        $stmt->bindParam(":stok", $stok);
        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    // hapus produk
    public function hapusProduk($id){

        $query = "DELETE FROM " . $this->table . "
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    // tambah stok produk
    public function tambahStok($id, $stokTambah){

        // validasi stok negatif
        if($stokTambah < 0){
            echo "Stok tidak boleh negatif";
            return false;
        }

        // ambil stok lama
        $queryCek = "SELECT stok FROM " . $this->table . "
                     WHERE id = :id";

        $stmtCek = $this->conn->prepare($queryCek);

        $stmtCek->bindParam(":id", $id);

        $stmtCek->execute();

        $data = $stmtCek->fetch(PDO::FETCH_ASSOC);

        $stokLama = $data['stok'];

        // stok baru
        $stokBaru = $stokLama + $stokTambah;

        // update stok
        $query = "UPDATE " . $this->table . "
                  SET stok = :stok
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":stok", $stokBaru);
        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

}
?>