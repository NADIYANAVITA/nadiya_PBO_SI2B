<?php
// Class induk
class Pegawai {
    public $npp;
    public $nama;

    public function __construct($npp, $nama) {
        $this->npp = $npp;
        $this->nama = $nama;
    }

    public function bekerja() {
        echo "{$this->nama} sedang bekerja sebagai pegawai.<br>";
    }
}

// Class anak mewarisi class induk
class KepalaDepartemen extends Pegawai {
    public $departemen;

    public function __construct($npp, $nama, $departemen) {
        parent::__construct($npp, $nama); // panggil constructor class induk
        $this->departemen = $departemen;
    }

    // Overriding method bekerja()
    public function bekerja() {
        echo "{$this->nama} sedang mengawasi departemen {$this->departemen}.<br>";
    }
}

// Testing
$p1 = new Pegawai("001", "Andi");
$p1->bekerja();  // Output: Andi sedang bekerja sebagai pegawai.

$k1 = new KepalaDepartemen("002", "Budi", "IT");
$k1->bekerja();  // Output: Budi sedang mengawasi departemen IT.
?>
