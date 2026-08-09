<?php
//nilai lebih besar sama dengan 75 lulus
//jika dia ikut olimpiade nasional maka auto lulus

$nilai = 70;
$is_oliampiade = true;

if ($nilai >= 75) {
    echo "Kamu Lulus";
} else {
    echo "Maaf Kamu Remedial";
}

if ($nilai >= 75 || $is_oliampiade) {
    echo "Kamu Lulus";
}else {
        echo "Maaf Kamu Remedial";
    }

class Siswa {

    public function __construct() {
        echo "Constructor dijalankan <br>";
    }

    public function belajar() {
        echo "Sedang belajar <br>";
    }

    public function __destruct() {
        echo "Destructor dijalankan";
    }

}

$siswa = new Siswa();

$siswa->belajar();


$tinggi = 5; 

for ($i = 1; $i <= $tinggi; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "* ";
    }
    echo "<br>";
}
?>