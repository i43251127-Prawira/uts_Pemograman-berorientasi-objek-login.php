<?php
class Nilai {
    private $angka;

    public function __construct($angka) {
        $this->angka = $angka;
    }

    // WAJIB ADA INI: Pintu untuk mengambil angka
    public function getAngka() {
        return $this->angka;
    }
}
?>