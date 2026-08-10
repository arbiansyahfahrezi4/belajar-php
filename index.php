<?php

echo "Halo Arbi";
echo "<br><br>";

// Tipe Data
$nama = "Arbi"; // string
$umur = 20; // integer
$tinggi = 170.5; // float
$aktif = true; // boolean
$punyaKTP = true; // Variabel  Operator Logika
$member = false; // variabel  operator OR (||)
$login = false; // Variabel  Operator NOT (!)
$angka = 10; // Variabel operator increment and decrement
$namabudi = "Budi";
$namabelakang = "Santoso";

echo "Nama: " . $nama;
echo "<br>";

echo "Umur: " . $umur;
echo "<br>";

echo "Tinggi: " . $tinggi;
echo "<br>";

echo "Status aktif: " . $aktif;
echo "<br><br>";


// Menampilkan data menggunakan variabel
echo "Nama saya $nama";
echo "<br><br>";


// Operator
$a = 5;
$b = 10;

echo "5 + 10 = " . ($a + $b);
echo "<br>";

echo "5 - 10 = " . ($a - $b);
echo "<br>";

echo "5 x 10 = " . ($a * $b);
echo "<br>";

echo "5 : 10 = " . ($a / $b);
echo "<br>";

echo "10 % 5 = " . ($b % $a);
echo "<br><br>";


// Operator Percabangan If Else

if ($umur >= 17) {
    echo "Sudah boleh membuat KTP";
} else {
    echo "Belum boleh membuat KTP";
}

echo "<br><br>";

// Operator Perbandingan

echo "Operator Perbandingan <br>";
echo "Nilai A = " . $a . "<br>";
echo "Nilai B = " . $b . "<br><br>"; // menampilkan  nilai  variabel

echo "Nilai A == B : ";
echo ($a == $b) ? "Benar" : "Salah"; // Membandingkanb nilai
echo "<br>";

echo "Nilai A  === B : ";
echo ($a === $b) ? "Benar" : "Salah"; // Membandingkan nilai dan tipe data
echo "<br>";

echo "Nilai A != B : ";
echo ($a != $b) ? "Benar" : "Salah"; // Mengecek Nilai berbeda
echo "<br>";

echo "Nilai A !== B : ";
echo ($a !== $b) ? "Benar" : "Salah"; // Mengecek nilai atau tipe data berbeda
echo "<br>";

echo "Nilai A > B : ";
echo ($a > $b) ? "Benar" : "Salah"; // Lebih besar
echo "<br>";

echo "Nilai A < B : ";
echo ($a < $b) ? "Benar" : "Salah"; // Lebih Kecil
echo "<br>";

echo "Nilai A >= B : ";
echo ($a >= $b) ? "Benar" : "Salah"; // lebih besar atau sama dengan
echo "<br>";

echo "Nilai A =< B : ";
echo ($a <= $b) ? "Benar" : "Salah"; // Lebih kecil atau sama dengan
echo "<br><br>";

// Operator Penugasan

echo "Nilai awal A = " . $a . "<br><br>";

echo "Operator Penugasan += <br>";
$a += 5;
echo "A + 5 = " . $a . "<br><br>";

echo "Operator Penugasan -= <br>";
$a -= 3;
echo "A - 3 = " . $a . "<br><br>";

echo "Operator Penugasan *= <br>";
$a *= 2;
echo "A * 2 = " . $a . "<br><br>";

echo "Operator Penugasan /= <br>";
$a /= 4;
echo "A / 4 = " . $a . "<br><br>";

echo "Operator Penugasan %= <br>";
$a %= 3;
echo "Sisa pembagian A % 3 = " . $a . "<br><br>";

// Operator Logika

echo "=== Operator Logika ===<br><br>";

echo "Nilai umur = " . $umur . "<br>";
echo "Punya KTP = ";
echo $punyaKTP ? "Ya" : "Tidak";
echo "<br><br>";

// Operator AND (&&)

echo "Operator && (AND) : ";
echo ($umur >= 17 && $punyaKTP == true) ? "Boleh membuat akun" : "Tidak boleh membuat akun";
echo "<br>";

// Operator OR (||)
$member = false;

echo "Operator || (OR) : ";
echo ($member == true || $umur >= 17) ? "Akses diterima" : "Akses ditolak";
echo "<br>";

// Operator NOT (!)
$login = false;

echo "Operator ! (NOT) : ";
echo (!$login) ? "Belum login" : "Sudah login";
echo "<br><br>";

// OPERATOR INCREMENT & DECREMENT

echo "=== Operator Increment & Decrement ===<br><br>";

echo "Nilai awal angka = " . $angka . "<br>";

// Increment (++)

$angka++;

echo "Setelah increment (++): " . $angka . "<br>";


// Increment dua kali

$angka++;

echo "Increment lagi (++): " . $angka . "<br>";


// Decrement (--)

$angka--;

echo "Setelah decrement (--): " . $angka . "<br>";


// Decrement dua kali

$angka--;

echo "Decrement lagi (--): " . $angka . "<br><br>";



// Operator String

echo $namabudi . " " . $namabelakang;
echo "<br><br>";

// Operator Bitwise (Biner)
echo "Operator Bitwise";
echo "<br>";

// Membuat Daftar Izin
$baca = 1; //0001
$tulis = 2; //0010
$hapus = 4; //0100
$admin = 8; //1000

// Mengizinkan User
$izinUser = $baca | $tulis | $hapus;

// Menampilkan Total User
echo "Total Izin User = " . $izinUser;
echo "<br>";

// mengecek izin user baca
if ($izinUser & $baca) {
    echo "User Boleh Membaca";
}

echo "<br>";
// mengecek izin user untuk admin
if ($izinUser & $admin) {
    echo "User adalah admin";
} else {
    echo "User ini bukan admin";
}
echo "<br>";

// menghapus izin hapus
$izinUser = $izinUser ^ $hapus;

echo "Izin setelah hapus akses hapus = " . $izinUser;
echo "<br><br>";

// Operator Pengulangan
echo "<p>Operator Perulangan</p>";
for ($i = 0; $i < 11; $i++){
    echo "<h4>ini adalah perulangan for ke $i<h4>"; //Perulangan For
}

echo "<br>";
$ulangi = 0;

while($ulangi < 11) {
    echo "<p>ini adalah perulangan while ke-$ulangi</p>";
    $ulangi++;
}
echo "<br><br>";

// Fungsi Printf

$txt = "Visual Studio Code";
printf("Aku belajar pemrograman PHP di %s<br>", $txt);
echo 'hari ini hari jum\'at<br>'; // Wajib ada slash disebelah tanda kutip untuk kata yang memakai tanda kutip

// konversi Tipe data di PHP

$foo = "1";  // mula-mula $foo dalam bentuk string (ASCII 49)
$foo *= 2;   // $foo sekarang adalah integer (2) dengan mmenggunakan fungsi  * kita bisa mengkonversi suatu tipe data
$foo = $foo * 1.3;  // $foo sekarang adalah float (2.6)
$foo = 5 * "10 Little Piggies"; // $foo sekarang adalah integer (50)
$foo = 5 * "10 Small Pigsap";     // $foo sekarang adalah integer (50)

// mmengahpus Variabel dari Memori

// membuat variabel $tmp
$tmp = 2901;

// menghapus variabel $tmp dengan menggunakan fungsi unset variabel yang kita buat akan terhapus
unset($tmp);

// mencoba mengakses variabel $tmp
echo $tmp;



