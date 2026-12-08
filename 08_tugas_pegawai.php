<?php
class Pegawai {
    private $nip;
    private $nama;
    protected $gajiDasar = 6000000;

    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    final public function getNip() {
        return $this->nip;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function getJenis() {
        return "Pegawai";
    }

    public function hitungGaji() {
        return $this->gajiDasar;
    }
}

class PegawaiTetap extends Pegawai {
    public function getJenis() {
        return "Tetap";
    }

    public function hitungGaji() {
        return $this->gajiDasar; // Rp6.000.000
    }
}

class PegawaiKontrak extends Pegawai {
    public function getJenis() {
        return "Kontrak";
    }

    public function hitungGaji() {
        return $this->gajiDasar - 2000000; // Rp4.000.000
    }
}

final class LaporanPegawai {
    public function tampilkan(Pegawai $pgw) {
        echo "NIP : " . $pgw->getNip() . "<br>";
        echo "Nama : " . $pgw->getNama() . "<br>";
        echo "Jenis : " . $pgw->getJenis() . "<br>";
        echo "Gaji : Rp" . number_format($pgw->hitungGaji(), 0, ',', '.');
        echo "<hr>";
    }
}

$dataPegawai = [
    new PegawaiTetap("P001", "Andi"),
    new PegawaiKontrak("P002", "Siti"),
    new PegawaiTetap("P003", "Budi")
];

$laporan = new LaporanPegawai();
foreach ($dataPegawai as $pgw) {
    $laporan->tampilkan($pgw);
}