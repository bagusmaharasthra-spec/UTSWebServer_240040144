<?php

require_once '../config/Database.php';
require_once '../classes/Product.php';

$database = new Database();
$db = $database->connect();

$product = new Product($db);

$dataProduk = $product->tampilProduk();

?>

<h2>Dashboard Inventaris</h2>

<a href="tambah_produk.php">Tambah Produk</a>

<br><br>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Nama Produk</th>
        <th>Jenis</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php while($row = $dataProduk->fetch(PDO::FETCH_ASSOC)) : ?>

    <tr>

        <td><?php echo $row['id']; ?></td>

        <td><?php echo $row['nama_produk']; ?></td>

        <td><?php echo $row['jenis_produk']; ?></td>

        <td><?php echo $row['harga']; ?></td>

        <td><?php echo $row['stok']; ?></td>

        <td>

            <?php
                if($row['stok'] < 5){
                    echo "Stok Menipis";
                } else {
                    echo "Aman";
                }
            ?>

        </td>

        <td>


        <a href="edit_produk.php?id=<?php echo $row['id']; ?>">
        Edit
    </a>
        |
            <a href="transaksi.php?id=<?php echo $row['id']; ?>">
                Transaksi
            </a>

            |
          <a href="tambah_stok.php?id=<?php echo $row['id']; ?>">
        Tambah Stok
    </a>

            |

            <a href="hapus_produk.php?id=<?php echo $row['id']; ?>">
                Hapus
            </a>

        </td>

    </tr>

    <?php endwhile; ?>

</table>