<?php
session_start();

// 1. CLASS PRODUK
class Produk {
    private $nama;
    private $harga;
    private $stok;

    public function __construct($nama, $harga, $stok) {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getHarga() {
        return $this->harga;
    }

    public function getStok() {
        return $this->stok;
    }

    public function kurangiStok($jumlah) {
        if ($this->stok >= $jumlah) {
            $this->stok -= $jumlah;
            return true;
        }
        return false;
    }
}

// 2. CLASS TRANSAKSI
class Transaksi {
    private $items = [];
    private $total = 0;

    public function tambahProduk(Produk $produk, $jumlah) {
        if ($produk->getStok() >= $jumlah) {
            $this->items[] = [
                'produk' => $produk,
                'jumlah' => $jumlah,
                'subtotal' => $produk->getHarga() * $jumlah
            ];
            return true;
        }
        return false;
    }

    public function hitungTotal() {
        $this->total = 0;
        foreach ($this->items as $item) {
            $this->total += $item['subtotal'];
        }
        return $this->total;
    }

    public function getItems() {
        return $this->items;
    }

    public function prosesBayar($uangBayar) {
        $this->hitungTotal();
        
        if ($uangBayar >= $this->total) {
            $kembalian = $uangBayar - $this->total;
            // Kurangi stok untuk semua item
            foreach ($this->items as $item) {
                $item['produk']->kurangiStok($item['jumlah']);
            }
            return $kembalian;
        } else {
            return "Error: Uang bayar kurang! Total belanja adalah Rp " . number_format($this->total, 0, ',', '.');
        }
    }
}

// 3. INISIALISASI DATA 
if (!isset($_SESSION['daftar_produk'])) {
    $_SESSION['daftar_produk'] = [
        'P01' => ['nama' => 'Mouse Wireless', 'harga' => 75000, 'stok' => 10],
        'P02' => ['nama' => 'Keyboard Mechanical', 'harga' => 350000, 'stok' => 5],
        'P03' => ['nama' => 'Flashdisk 32GB', 'harga' => 60000, 'stok' => 15]
    ];
}

// Variabel default untuk dikirim ke frontend
$pesan = "";
$transaksi_berhasil = false;
$data_transaksi = [];

// 4. PROSES POST DARI FORM
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $kode_produk = $_POST['kode_produk'];
    $jumlah_beli = (int)$_POST['jumlah_beli'];
    $uang_bayar = (int)$_POST['uang_bayar'];

    if (isset($_SESSION['daftar_produk'][$kode_produk]) && $jumlah_beli > 0) {
        $data = $_SESSION['daftar_produk'][$kode_produk];
        $produk = new Produk($data['nama'], $data['harga'], $data['stok']);

        $transaksi = new Transaksi();
        $bisa_tambah = $transaksi->tambahProduk($produk, $jumlah_beli);

        if ($bisa_tambah) {
            $hasil_bayar = $transaksi->prosesBayar($uang_bayar);

            if (is_numeric($hasil_bayar)) {
                $transaksi_berhasil = true;
                $data_transaksi['items'] = $transaksi->getItems();
                $data_transaksi['total'] = $transaksi->hitungTotal();
                $data_transaksi['bayar'] = $uang_bayar;
                $data_transaksi['kembalian'] = $hasil_bayar;
                
                // Update sisa stok ke Session
                $_SESSION['daftar_produk'][$kode_produk]['stok'] = $produk->getStok();
                $pesan = "Transaksi berhasil diproses!";
            } else {
                $pesan = $hasil_bayar;
            }
        } else {
            $pesan = "Error: Stok tidak mencukupi!";
        }
    } else {
        $pesan = "Pilih produk dan masukkan jumlah dengan benar!";
    }
}
?>