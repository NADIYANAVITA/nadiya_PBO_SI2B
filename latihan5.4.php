<?php
// Class Induk
class Kendaraan {
    public $merek;
    public $harga;

    function __construct($merek, $harga) {
        $this->merek = $merek;
        $this->harga = $harga;
    }
}

// Class Turunan
class Pesawat extends Kendaraan {
    private $tinggiMaks;
    private $kecepatanMaks;

    // Setter
    public function setTinggiMaks($tinggi) {
        $this->tinggiMaks = $tinggi;
    }

    public function setKecepatanMaks($kecepatan) {
        $this->kecepatanMaks = $kecepatan;
    }

    // Getter
    public function bacaTinggiMaks() {
        return $this->tinggiMaks;
    }

    // Method untuk menghitung biaya operasional
    public function biayaOperasional() {
        $harga = $this->harga * 1000000; // Harga juta -> rupiah
        $tinggi = $this->tinggiMaks;
        $kecepatan = $this->kecepatanMaks;

        if ($tinggi > 5000 && $kecepatan > 800) {
            $biaya = 0.30 * $harga;
        } elseif ($tinggi >= 3000 && $tinggi <= 5000 && $kecepatan >= 500 && $kecepatan <= 800) {
            $biaya = 0.20 * $harga;
        } elseif ($tinggi < 3000 && $kecepatan < 500) {
            $biaya = 0.10 * $harga;
        } else {
            $biaya = 0.05 * $harga;
        }
        return $biaya;
    }

    // Method cetak hasil
    public function cetakInfo() {
        echo "Biaya operasional pesawat '{$this->merek}' ".
        "dengan harga Rp ".number_format($this->harga * 1000000, 0, ",", ".").
        " yang memiliki tinggi maksimum {$this->tinggiMaks} feet ".
        "dan kecepatan maksimum {$this->kecepatanMaks} km/jam adalah Rp ".
        number_format($this->biayaOperasional(), 0, ",", ".")."<br><br>";
    }
}

// Data Pesawat
$pesawat1 = new Pesawat("Boeing 737", 2000);
$pesawat1->setTinggiMaks(7500);
$pesawat1->setKecepatanMaks(650);

$pesawat2 = new Pesawat("Boeing 747", 3500);
$pesawat2->setTinggiMaks(5800);
$pesawat2->setKecepatanMaks(750);

$pesawat3 = new Pesawat("Cassa", 750);
$pesawat3->setTinggiMaks(3500);
$pesawat3->setKecepatanMaks(500);

// Cetak Hasil
$pesawat1->cetakInfo();
$pesawat2->cetakInfo();
$pesawat3->cetakInfo();
?>
