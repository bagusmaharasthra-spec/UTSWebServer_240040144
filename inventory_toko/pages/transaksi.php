<?php

require_once '../config/Database.php';
require_once '../classes/Transaction.php';

$database = new Database();
$db = $database->connect();

$transaction = new Transaction($db);

$message = "";

$product_id = $_GET['id'];

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $jumlah = $_POST['jumlah'];

    if($transaction->tambahTransaksi($product_id, $jumlah)){
        $message = "Transaksi berhasil";
    } else {
        $message = "Transaksi gagal";
    }
}

?>

<h2>Transaksi Produk</h2>

<p><?php echo $message; ?></p>

<form method="POST">

    <label>Jumlah Transaksi</label><br>

    <input type="number" name="jumlah" required>

    <br><br>

    <button type="submit">Simpan Transaksi</button>

</form>

<br>

<a href="dashboard.php">Kembali ke Dashboard</a>