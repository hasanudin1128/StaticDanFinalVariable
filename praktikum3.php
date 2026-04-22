<?php

class Produk {
    public static $jumlahProduk = 0;
    
    public $nama;
    public $harga;

    public function __construct($nama, $harga) {
        $this->nama = $nama;
        $this->harga = $harga;
    }

    public function tambahProduk() {
        self::$jumlahProduk++;
    }

    public function tampilkanDetail() {
        echo "Nama Produk: " . $this->nama . " | Harga: Rp" . number_format($this->harga, 0, ',', '.') . "<br>";
    }
}

class Transaksi {
    final public function prosesTransaksi($produk) {
        echo "Memproses transaksi untuk: <strong>" . $produk->nama . "</strong>... <br>";
        echo "Status: <span style='color: green;'>Transaksi Berhasil!</span><br><br>";
    }
}

$p1 = new Produk("Laptop ASUS", 12000000);
$p1->tambahProduk();

$p2 = new Produk("Mouse Logitech", 250000);
$p2->tambahProduk();

$p3 = new Produk("Keyboard Mechanical", 750000);
$p3->tambahProduk();

echo "- Daftar Produk -<br>";
$p1->tampilkanDetail();
$p2->tampilkanDetail();
$p3->tampilkanDetail();
echo "<hr>";

echo "<strong>Total Jenis Produk Tersedia: " . Produk::$jumlahProduk . "</strong><br><hr>";

echo "- Simulasi Transaksi -<br>";
$transaksi = new Transaksi();
$transaksi->prosesTransaksi($p1);
$transaksi->prosesTransaksi($p3);

?>