<?php

require_once '../config/Database.php';
require_once '../classes/Product.php';

$database = new Database();
$db = $database->connect();

$product = new Product($db);

$id = $_GET['id'];

if($product->hapusProduk($id)){

    header("Location: dashboard.php");

} else {

    echo "Produk gagal dihapus";

}
?>