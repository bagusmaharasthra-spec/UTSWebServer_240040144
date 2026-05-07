<?php

require_once '../config/Database.php';
require_once '../classes/Product.php';

$database = new Database();
$db = $database->connect();

$product = new Product($db);

$id = $_GET['id'];

$getData = $product->getProdukById($id);

$row = $getData->fetch(PDO::FETCH_ASSOC);

$message = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $nama = $_POST['nama_produk'];
    $jenis = $_POST['jenis_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    if($product->updateProduk($id, $nama, $jenis, $harga, $stok)){

        header("Location: dashboard.php");

    } else {

        $message = "Gagal update produk";
    }
}

?>

<h2>Edit Produk</h2>

<p><?php echo $message; ?></p>

<form method="POST">

    <label>Nama Produk</label><br>

    <input type="text"
           name="nama_produk"
           value="<?php echo $row['nama_produk']; ?>"
           required>

    <br><br>

    <label>Jenis Produk</label><br>

    <select name="jenis_produk">

        <option value="Laptop"
        <?php if($row['jenis_produk'] == 'Laptop') echo 'selected'; ?>>
            Laptop
        </option>

        <option value="Smartphone"
        <?php if($row['jenis_produk'] == 'Smartphone') echo 'selected'; ?>>
            Smartphone
        </option>

    </select>

    <br><br>

    <label>Harga</label><br>

    <input type="number"
           name="harga"
           value="<?php echo $row['harga']; ?>"
           required>

    <br><br>

    <label>Stok</label><br>

    <input type="number"
           name="stok"
           value="<?php echo $row['stok']; ?>"
           required>

    <br><br>

    <button type="submit">Update Produk</button>

</form>

<br>

<a href="dashboard.php">Kembali ke Dashboard</a>