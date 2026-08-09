<?php

// ===========================
// Konsep OOP Class, Object, Property
// ===========================

class Siswa {
    public $nama = "Arbi";
    public $kelas = "XI RPL";
}

$siswa = new Siswa();
echo $siswa->nama;
echo "<br>";
echo $siswa->kelas;
echo "<hr>";


// ===========================
// Konsep OOP Method
// ===========================

class Mahasiswa {
    public function belajar() {
        echo "Saya sedang belajar OOP di PHP";
    }
}

$mahasiswa = new Mahasiswa();
$mahasiswa->belajar();
echo "<hr>";


// ===========================
// Konsep OOP Constructor
// ===========================

class Mahasiswa1 {
    public function __construct() {
        echo "Object Berhasil dibuat";
    }
}

$mahasiswa1 = new Mahasiswa1();
echo "<hr>";


// ===========================
// Konsep OOP Destructor
// ===========================

class mahasiswa2 {
    public function __construct() {
        echo "Object dibuat";
        echo "<br>";
    }

    public function __destruct() {
        echo "Object dihapus";
    }
}

$mahasiswa2 = new mahasiswa2();
echo "<hr>";


// ===========================
// Keyword Public
// ===========================

class Mahasiswa3
{
    public $nama3 = "Arbi";

    public function tampilNama()
    {
        echo $this->nama3;
    }
}

$mahasiswa3 = new Mahasiswa3();
echo $mahasiswa3->nama3;

echo "<hr>";


// ===========================
// Keyword Private
// ===========================

class Siswa4 {
    private $nama4 = "Arbi";
    
    public function tampil() {
        echo $this->nama4;
    }
}

$siswa4 = new Siswa4();
$siswa4->tampil();
echo "<hr>";


// ===========================
// Keyword Protected dan Inheritance (Pewarisan)
// ===========================

class Hewan {
    protected $hewan1 = "Kucing";
}

class Peliharaan extends Hewan {
    public function tampil1() {
        echo $this->hewan1;
    }
}

$peliharaan = new Peliharaan();
$peliharaan->tampil1();
echo "<hr>";

// ===========================
// Keyword Parent
// ===========================

class kendaraan {
    public function hidup() {
        echo "Mesin Hidup ";
    }
}

class Mobil extends kendaraan {
    public function hidup() {
        parent::hidup();
        echo "- Mobil siap digunakan";
    }
}

$mobil = new Mobil();
$mobil->hidup();
echo "<hr>";

// ===========================
// Keyword static
// ===========================

class Kalkulator {
    public static $phi = 3.14;
}
echo Kalkulator::$phi;
echo "<br>";
echo "<hr>";

// ===========================
// Keyword self
// ===========================

class kalkulator1 {
    public static $phi1 = 3.14;

    public function tampil2() {
        echo self::$phi1;
    }
}

$k = new kalkulator1();
$k->tampil2();
echo "<br>";
echo "<hr>";

// ===========================
// Keyword abstract
// ===========================

abstract class Kendaraan1 {
    abstract public function jalan();
}

class Motor extends Kendaraan1 {
    public function jalan() {
        echo "Motor Berjalan";
    }
}

$motor = new Motor();
$motor->jalan();
echo "<br>";
echo "<hr>";

// Kalau abstract class turunan punya constructor sendiri

abstract class Kendaraan2 {
    public function __construct() {
        echo "Constructor Kendaraan";
        echo "<br>";
    }

    abstract public function jalan();
}

class Mobil1 extends Kendaraan2 {
    public function __construct() {
        parent::__construct();
        echo "Constructor Mobil";
        echo "<br>";
    }

    public function jalan() {
        echo "Mobil Berjalan";
    }
}

$mobil1 = new Mobil1();
$mobil1->jalan();
echo "<br>";
echo "<hr>";

// ===========================
// Keyword Interface dan Implements
// ===========================

interface Hewan2 {
    public function makan();
    public function tidur();
}

class Kucing implements Hewan2 {
    public function makan() {
        echo "Kucing sedang makan";
        echo "<br>";
    }

    public function tidur() {
        echo "Kucing sedang tidur";
    }
}

$kucing = new Kucing();
$kucing->makan();
$kucing->tidur();
echo "<br>";
echo "<hr>";

// ===========================
// Keyword Trait dan use
// ===========================

trait salam {
    public function halo() {
        echo "Halo Semuanya";
    }
}

class Guru {
    use salam;
}

class Murid {
    use salam;
}

$guru = new Guru();
$guru->halo();
echo "<br>";
$murid1 = new Murid();
$murid1->halo();
echo "<br>";
echo "<hr>";


