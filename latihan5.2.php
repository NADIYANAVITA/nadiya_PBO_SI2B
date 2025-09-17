<?php
class manusia{
    public $nama;
    public $umur;
    public $gender;

    function bicara(){
        echo "Selamat Datang";
    }

    function getInfo(){
        echo "Nama = ".$this->nama."<br/>";
        echo "Umur = ".$this->umur."<br/>";
        echo "JK = ".$this->gender."<br/>";
    }
}

class ayah extends manusia{
    function pekerjaan(){
        echo "Pekerjaan = Pegawai Negeri Sipil<br/>";
    }
}

class ibu extends manusia{
    function pekerjaan(){
        echo "Pekerjaan = Ibu Rumah Tangga<br/>";
    }
}

class anak extends manusia{
    function pekerjaan(){
        echo "Pekerjaan = Pelajar<br/>";
    }
}

// ===== OUTPUT =====
$objekAyah = new ayah();
$objekAyah->nama = "Budi";
$objekAyah->gender = "Laki-Laki";
$objekAyah->umur = "45";
echo "<h3>Info Ayah</h3>";
$objekAyah->getInfo();
$objekAyah->pekerjaan();
echo "<hr>";

$objekIbu = new ibu();
$objekIbu->nama = "Dini";
$objekIbu->gender = "Perempuan";
$objekIbu->umur = "38";
echo "<h3>Info Ibu</h3>";
$objekIbu->getInfo();
$objekIbu->pekerjaan();
echo "<hr>";

$objekAnak = new anak();
$objekAnak->nama = "Ardi";
$objekAnak->gender = "Laki-Laki";
$objekAnak->umur = "15";
echo "<h3>Info Anak</h3>";
$objekAnak->getInfo();
$objekAnak->pekerjaan();
?>
