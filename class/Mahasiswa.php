<?php
require_once "User.php";
require_once "CetakLaporan.php";

class Mahasiswa extends User implements CetakLaporan {
    private $nim;
    private $dataNilai = [];

    public function __construct($nama, $nim) {
        parent::__construct($nama);
        $this->nim = $nim;
    }

    public function tambahData($mk, $nilai) {
        $this->dataNilai[] = ['mk' => $mk, 'nilai' => $nilai];
    }

    public function hitungIPK() {
        $totalNilai = 0;
        if (empty($this->dataNilai)) return 0;
        foreach ($this->dataNilai as $data) {
            $totalNilai += $data['nilai']->getAngka();
        }
        return $totalNilai / count($this->dataNilai);
    }

    public function cetak() {
        $ipk = number_format($this->hitungIPK(), 2);
        
        $html = "<div class='card'>";
        $html .= "<h2>Kartu Hasil Studi</h2>";
        $html .= "<p><strong>Nama:</strong> <span class='aksen-biru'>" . $this->nama . "</span></p>";
        $html .= "<p><strong>NIM:</strong> <span class='aksen-biru'>" . $this->nim . "</span></p>";
        
        $html .= "<table>";
        $html .= "<thead><tr><th>MATA KULIAH</th><th style='text-align:right'>NILAI</th></tr></thead>";
        $html .= "<tbody>";
        
        foreach ($this->dataNilai as $data) {
            $html .= "<tr>
                        <td>" . $data['mk']->getNama() . " (" . $data['mk']->getSks() . " SKS)</td>
                        <td style='text-align:right' class='nilai-bold'>" . $data['nilai']->getAngka() . "</td>
                      </tr>";
        }
        
        $html .= "</tbody></table>";
        $html .= "<div class='ipk-box'>IPK: " . $ipk . "</div>";
        $html .= "</div>";
        
        return $html;
    }
}
?>