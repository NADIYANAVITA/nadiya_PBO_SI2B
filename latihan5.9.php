<?php
class Perpustakaan {
    public $nomor;
    public $nama;

    // Overloading menggunakan __call()
    public function __call($method, $args) {
        if ($method == "inputdata") {
            if (count($args) == 0) {
                echo "Input data kosong.<br>";
            } elseif (count($args) == 1 && is_int($args[0])) {
                echo "Input data berdasarkan nomor: {$args[0]}<br>";
            } elseif (count($args) == 1 && is_string($args[0])) {
                echo "Input data berdasarkan nama: {$args[0]}<br>";
            } else {
                echo "Format input tidak dikenali.<br>";
            }
        }
    }
}

// Testing
$p = new Perpustakaan();
$p->inputdata();           // Output: Input data kosong.
$p->inputdata(123);        // Output: Input data berdasarkan nomor: 123
$p->inputdata("Buku A");   // Output: Input data berdasarkan nama: Buku A
?>
