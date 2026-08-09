<?php

class Siswa {
    protected $nama = "Arbi";
    protected $kelas = "XI RPL";
}

class Perkenalan extends Siswa {
    public function tampil() {
        echo $this->nama;
        echo "<br>";
    }

    public function tampil1() {
        echo $this->kelas;
        echo "<br>";
    }

    public function tampil2() {
        echo "Halo nama saya Arbi";
    }
}

$siswa = new Perkenalan();
$siswa->tampil();
$siswa->tampil1();
$siswa->tampil2();
echo "<hr>";

class nilai {
    private $nilai = 90;

    public function tampilNilai() {
        echo $this->nilai;
    }
}

$nilai = new nilai();
$nilai->tampilNilai();
echo "<hr>";

class Hewan {
    public function hewan() {
        echo "dibawah ini adalah suara Hewan:";
        echo "<br>";
    }
}

class Kucing extends Hewan {
    public function hewan() {
        parent::hewan();
        echo "Suara Kucing: Meong!!";
        echo "<br>";
        echo "Suara Ayam: Kukuruyuk!!";
    }
}
$hewan = new Kucing();
$hewan->hewan();
