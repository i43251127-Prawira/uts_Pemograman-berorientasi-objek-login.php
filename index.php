<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
// ==========================================
// 1. LOGIKA BACKEND (OOP) 
// ==========================================
class User {
    public $nama;
    public function __construct($nama) { $this->nama = $nama; }
}

class MataKuliah {
    private $namaMK, $sks;
    public function __construct($n, $s) { $this->namaMK = $n; $this->sks = $s; }
    public function getNama() { return $this->namaMK; }
    public function getSks() { return $this->sks; }
}

class Nilai {
    private $angka;
    public function __construct($a) { $this->angka = $a; }
    public function getAngka() { return $this->angka; }
}

class Mahasiswa extends User {
    public $nim;
    public $dataNilai = [];

    public function __construct($nama, $nim) {
        parent::__construct($nama);
        $this->nim = $nim;
    }

    public function tambahNilai($mk, $nilai) {
        $this->dataNilai[] = ['mk' => $mk, 'nilai' => $nilai];
    }

    public function hitungIPK() {
        if (empty($this->dataNilai)) return 0;
        $total = 0;
        foreach ($this->dataNilai as $d) { $total += $d['nilai']->getAngka(); }
        return $total / count($this->dataNilai);
    }

    public function getStatus() {
        return $this->hitungIPK() >= 3.0 ? "Lulus" : "Perbaikan";
    }
}

// ==========================================
// 2. PERSIAPAN DATA (Ditaruh paling atas agar tidak Undefined)
// ==========================================
$mks = [
    new MataKuliah("Pemrograman Berorientasi Objek", 3),
    new MataKuliah("Manajemen Pemasaran Digital", 3),
    new MataKuliah("Workshop Desain Grafis", 2),
    new MataKuliah("Visualisasi Bisnis", 2)
];

$names = ["Faher Prawira", "Alay Alfarizi", "Rangga Herlambang", "Akedi Setiawan", "Tisna Syahdan"];
$mhsList = []; 

foreach ($names as $i => $name) {
    $m = new Mahasiswa($name, "23000" . ($i + 1));
    foreach ($mks as $mk) {
        // Memberikan nilai random antara 3.0 sampai 4.0
        $m->tambahNilai($mk, new Nilai(rand(30, 40) / 10));
    }
    $mhsList[] = $m;
}

// Menghitung Rata-rata IPK Kelas untuk statistik
$totalIPK = 0;
foreach($mhsList as $m) { $totalIPK += $m->hitungIPK(); }
$rataRataIPK = number_format($totalIPK / count($mhsList), 2);

// Navigasi Halaman
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIAKAD MINI - Professional Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS MODERN - FIX TAMPILAN PUTIH POLOS */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #f4f7fe; display: flex; color: #1b2559; min-height: 100vh; }
        
        /* SIDEBAR STYLING */
        .sidebar { width: 260px; background: #111c44; color: white; height: 100vh; position: fixed; padding: 30px 20px; }
        .sidebar h2 { color: #4318ff; margin-bottom: 30px; font-size: 20px; font-weight: 800; display: flex; align-items: center; gap: 10px; }
        .nav-link { display: flex; align-items: center; gap: 12px; padding: 15px; color: #a3b1cc; text-decoration: none; font-weight: 600; border-radius: 12px; margin-bottom: 5px; transition: 0.3s; }
        .nav-link.active { background: #4318ff; color: white; box-shadow: 0 4px 15px rgba(67, 24, 255, 0.3); }

        /* MAIN CONTENT AREA */
        .main { margin-left: 260px; padding: 40px; width: calc(100% - 260px); }
        .header { margin-bottom: 35px; }
        
        /* STATS CARDS */
        .stats-row { display: flex; gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 25px; border-radius: 20px; flex: 1; display: flex; align-items: center; gap: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
        .stat-card i { background: #f4f7fe; color: #4318ff; padding: 18px; border-radius: 18px; font-size: 20px; }

        /* KHS CARDS GRID */
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(450px, 1fr)); gap: 30px; }
        .card { background: white; border-radius: 25px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid #eef0f2; }
        
        .status-badge { padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; }
        .status-lulus { background: #e6fffa; color: #38b2ac; }
        .status-perbaikan { background: #fff5f5; color: #e53e3e; }

        /* TABLE & PROGRESS BAR */
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        td { padding: 15px 0; border-bottom: 1px solid #f9fafb; }
        .progress-bar { background: #edf2f7; border-radius: 10px; height: 6px; width: 100%; margin-top: 8px; overflow: hidden; }
        .progress-fill { background: #4318ff; height: 100%; border-radius: 10px; }
        .ipk-footer { background: #4318ff; color: white; padding: 18px; border-radius: 18px; text-align: center; font-weight: 800; margin-top: 25px; font-size: 18px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2><i class="fas fa-graduation-cap"></i> SIAKAD MINI</h2>
        <a href="?page=dashboard" class="nav-link <?= ($page == 'dashboard') ? 'active' : '' ?>">
            <i class="fas fa-th-large"></i> Dashboard
        </a>
        <a href="?page=mahasiswa" class="nav-link <?= ($page == 'mahasiswa') ? 'active' : '' ?>">
            <i class="fas fa-user-friends"></i> Mahasiswa
        </a>
        <a href="?page=matakuliah" class="nav-link <?= ($page == 'matakuliah') ? 'active' : '' ?>">
            <i class="fas fa-book"></i> Mata Kuliah
        </a>
        <a href="logout.php" class="nav-link">
    <i class="fas fa-sign-out-alt"></i> Logout
</a>
    </div>

    <div class="main">
        <?php if ($page == 'mahasiswa'): ?>
            <div class="header"><h1>Daftar Mahasiswa</h1><p>Data mahasiswa aktif kelas ini.</p></div>
            <div class="grid">
                <?php foreach ($mhsList as $m): ?>
                    <div class="stat-card">
                        <i class="fas fa-user-circle" style="font-size: 30px;"></i>
                        <div><h3><?= $m->nama ?></h3><p>NIM: <?= $m->nim ?></p></div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php elseif ($page == 'matakuliah'): ?>
            <div class="header"><h1>Daftar Mata Kuliah</h1><p>Kurikulum semester berjalan.</p></div>
            <div class="grid">
                <?php foreach ($mks as $mk): ?>
                    <div class="stat-card">
                        <i class="fas fa-book-open"></i>
                        <div><h3><?= $mk->getNama() ?></h3><p>Beban: <?= $mk->getSks() ?> SKS</p></div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <div class="header">
                <h1>Academic Dashboard</h1>
                <p>Selamat Datang, <strong>Dosen: Eka Yuniar, S.Kom., MMSI</strong></p>
            </div>

            <div class="stats-row">
                <div class="stat-card"><i class="fas fa-users"></i><div><h3>5</h3><p>Total Mahasiswa</p></div></div>
                <div class="stat-card"><i class="fas fa-chart-line"></i><div><h3><?= $rataRataIPK ?></h3><p>Rata-rata IPK Kelas</p></div></div>
                <div class="stat-card"><i class="fas fa-calendar-check"></i><div><h3>Aktif</h3><p>Status Semester</p></div></div>
            </div>

            <h2 style="margin-bottom: 25px;">KHS Mahasiswa Terbaru</h2>
            <div class="grid">
                <?php foreach ($mhsList as $m): ?>
                    <div class="card">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                            <h3 style="font-size:16px;">Kartu Hasil Studi</h3>
                            <span class="status-badge <?= ($m->getStatus() == 'Lulus') ? 'status-lulus' : 'status-perbaikan' ?>">
                                <?= $m->getStatus() ?>
                            </span>
                        </div>
                        <p>Nama: <strong style="color:#4318ff;"><?= $m->nama ?></strong></p>
                        <p>NIM: <strong><?= $m->nim ?></strong></p>
                        
                        <table>
                            <tbody>
                                <?php foreach ($m->dataNilai as $n): ?>
                                    <tr>
                                        <td style="width: 80%;">
                                            <div style="font-size:14px; font-weight:600;"><?= $n['mk']->getNama() ?></div>
                                            <div class="progress-bar">
                                                <div class="progress-fill" style="width: <?= ($n['nilai']->getAngka() / 4) * 100 ?>%;"></div>
                                            </div>
                                        </td>
                                        <td style="text-align:right; font-weight:800; color:#4318ff;"><?= number_format($n['nilai']->getAngka(), 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div class="ipk-footer">TOTAL IPK: <?= number_format($m->hitungIPK(), 2) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>