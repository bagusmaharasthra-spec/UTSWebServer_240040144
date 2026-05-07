<?php

require_once '../config/Database.php';
require_once '../classes/Product.php';

$database = new Database();
$db = $database->connect();

$product = new Product($db);

$message = "";

$id = $_GET['id'];

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $stokTambah = $_POST['stok_tambah'];

    if($product->tambahStok($id, $stokTambah)){

        $message = "Stok berhasil ditambahkan";

    } else {

        $message = "Gagal menambah stok";
    }
}

?>

<h2>Tambah Stok Produk</h2>

<p><?php echo $message; ?></p>

<form method="POST">

    <label>Jumlah Stok</label><br>

    <input type="number" name="stok_tambah" required>

    <br><br>

    <button type="submit">Tambah Stok</button>

</form>

<br>

<a href="dashboard.php">Kembali ke Dashboard</a>