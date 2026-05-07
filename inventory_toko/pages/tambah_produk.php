<?php

require_once '../config/Database.php';
require_once '../classes/Product.php';

$database = new Database();
$db = $database->connect();

$product = new Product($db);

$message = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $nama = $_POST['nama_produk'];
    $jenis = $_POST['jenis_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    if($product->tambahProduk($nama, $jenis, $harga, $stok)){
        $message = "Produk berhasil ditambahkan";
    } else {
        $message = "Produk gagal ditambahkan";
    }
}

?>

<h2>Tambah Produk</h2>

<p><?php echo $message; ?></p>

<form method="POST">

    <label>Nama Produk</label><br>
    <input type="text" name="nama_produk" required>
    <br><br>

    <label>Jenis Produk</label><br>

    <select name="jenis_produk" required>
        <option value="Laptop">Laptop</option>
        <option value="Smartphone">Smartphone</option>
    </select>

    <br><br>

    <label>Harga</label><br>
    <input type="number" name="harga" required>
    <br><br>

    <label>Stok</label><br>
    <input type="number" name="stok" required>
    <br><br>

    <button type="submit">Simpan Produk</button>

</form>

<br>

<a href="dashboard.php">Kembali ke Dashboard</a>