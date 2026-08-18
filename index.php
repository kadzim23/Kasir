<?php
// Menghubungkan file frontend ini dengan file backend
require_once 'backend.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Kasir</title>
</head>
<body>

    <h2>Daftar Barang</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['daftar_produk'] as $kode => $prod) : ?>
            <tr>
                <td><?= $kode ?></td>
                <td><?= $prod['nama'] ?></td>
                <td>Rp <?= number_format($prod['harga'], 0, ',', '.') ?></td>
                <td><?= $prod['stok'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if ($pesan): ?>
        <p><strong>Status:</strong> <?= $pesan ?></p>
    <?php endif; ?>

    <br>
    <h2>Form Transaksi</h2>
    <!-- action="" artinya form akan dikirim ke halaman ini sendiri, lalu diproses oleh backend.php yang sudah di-include -->
    <form action="" method="POST">
        <p>
            <label>Pilih Produk:</label><br>
            <select name="kode_produk" required>
                <option value="">-- Pilih Barang --</option>
                <?php foreach ($_SESSION['daftar_produk'] as $kode => $prod) : ?>
                    <option value="<?= $kode ?>"><?= $prod['nama'] ?> - Rp <?= number_format($prod['harga'], 0, ',', '.') ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label>Jumlah Beli:</label><br>
            <input type="number" name="jumlah_beli" min="1" required>
        </p>
        <p>
            <label>Nominal Uang Bayar:</label><br>
            <input type="number" name="uang_bayar" min="0" required>
        </p>
        <p>
            <button type="submit" name="submit">Proses Pembayaran</button>
        </p>
    </form>

    <?php if ($transaksi_berhasil && !empty($data_transaksi)): ?>
    <hr>
    <div>
        <h3>Ringkasan Belanja</h3>
        <ul>
            <?php foreach ($data_transaksi['items'] as $item): ?>
                <li>
                    <?= $item['produk']->getNama() ?> 
                    (<?= $item['jumlah'] ?> x Rp <?= number_format($item['produk']->getHarga(), 0, ',', '.') ?>) = 
                    Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <p>Total Bayar: Rp <?= number_format($data_transaksi['total'], 0, ',', '.') ?></p>
        <p>Uang Diterima: Rp <?= number_format($data_transaksi['bayar'], 0, ',', '.') ?></p>
        <p>Kembalian: Rp <?= number_format($data_transaksi['kembalian'], 0, ',', '.') ?></p>
    </div>
    <?php endif; ?>

  <p>asli</p>

</body>
</html>