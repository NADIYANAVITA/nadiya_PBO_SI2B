<?php
// Parent Class
class Employee {
    var $nama, $tahunKerja, $gaji;
    function __construct($n,$t,$g){
        $this->nama=$n; $this->tahunKerja=$t; $this->gaji=$g;
    }
    function getGaji(){ return $this->gaji; }
}

// Programmer (Inheritance + Overriding)
class Programmer extends Employee {
    function getGaji(){
        if($this->tahunKerja < 1) return $this->gaji;
        $bonus = ($this->tahunKerja <= 10 ? 0.01 : 0.02) * $this->tahunKerja * $this->gaji;
        return $this->gaji + $bonus;
    }
}

// Director (Inheritance + Overriding)
class Director extends Employee {
    function getGaji(){
        $bonus = 0.5 * $this->tahunKerja * $this->gaji;
        $tunjangan = 0.1 * $this->tahunKerja * $this->gaji;
        return $this->gaji + $bonus + $tunjangan;
    }
}

// WeeklyEmployee (Inheritance + Overriding)
class WeeklyEmployee extends Employee {
    var $harga, $stok, $terjual;
    function __construct($n,$t,$g,$h,$s,$tj){
        parent::__construct($n,$t,$g);
        $this->harga=$h; $this->stok=$s; $this->terjual=$tj;
    }
    function getGaji(){
        $bonus = ($this->terjual > 0.7*$this->stok ? 0.1 : 0.03) * $this->harga * $this->terjual;
        return $this->gaji + $bonus;
    }
}

// Overloading 
class Hitung {
    function __call($m, $a){
        if($m=="total"){
            if(count($a)==1) return $a[0];          // gaji 1 bulan
            if(count($a)==2) return $a[0]*$a[1];    // gaji × bulan
        }
    }
}

// ==== Tes ====
$p = new Programmer("Budi",5,5000000);
echo "Programmer: $p->nama<br>Gaji: Rp ".$p->getGaji()."<br><br>";

$d = new Director("Ani",8,10000000);
echo "Director: $d->nama<br>Gaji: Rp ".$d->getGaji()."<br><br>";

$w = new WeeklyEmployee("Citra",2,2000000,10000,100,80);
echo "Pegawai Mingguan: $w->nama<br>Gaji: Rp ".$w->getGaji()."<br><br>";

$h = new Hitung();
echo "Total Gaji 1 Bulan: Rp ".$h->total(5000000)."<br>";
echo "Total Gaji 6 Bulan: Rp ".$h->total(5000000,6)."<br>";
?>
