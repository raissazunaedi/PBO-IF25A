<?php

namespace Pbo\Marketplace;

trait Produk {

    // Property
    private string $kode;
    private string $nama;
    private int $harga;
    private int $stok;

    // Pajak
    public function pajak() {
        return 0.11 * 100;
    }

    // Constructor
    public function __construct() {
    }

    // Setter
    public function setKode($kode) {
        $this->kode = $kode;
        return $this;
    }

    public function setNama($nama) {
        $this->nama = $nama;
        return $this;
    }

    public function setHarga($harga) {
        if ($harga <= 0) {
            echo "Harga tidak boleh 0";
            exit();
        }

        $this->harga = $harga;
        return $this;
    }

    public function setStok($stok) {
        if ($stok <= 0) {
            echo "Stok tidak boleh 0";
            exit();
        }

        $this->stok = $stok;
        return $this;
    }

    // Getter
    public function getKode() {
        return $this->kode;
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

    // Total harga setelah pajak
    public function total() {
        return $this->harga + ($this->harga * ($this->pajak() / 100));
    }
}
