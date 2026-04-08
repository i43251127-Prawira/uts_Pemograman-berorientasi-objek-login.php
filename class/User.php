<?php
class User {
    // Pakai protected agar class anak (Mahasiswa/Dosen) bisa akses $nama
    protected $nama;

    public function __construct($nama) {
        $this->nama = $nama;
    }

    // Method ini akan di-override (ditimpa) oleh class anak
    public function info() {
        return "User: " . $this->nama;
    }
}
?>