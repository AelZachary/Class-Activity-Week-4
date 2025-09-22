<?php

require_once "mahasiswa.php";
require_once "mahasiswa2.php";
require_once "kelas.php";

// Mengubah data mahasiswa pertama
$mhs1 = new MhsBeasiswa(1, "Rina", "72180223", "Teknik Informatika", "rina.jpg", "rina@ciputra.ac.id", 3.8, "Gold");

// Mengubah data mahasiswa kedua
$mhs2 = new MhsBeasiswa();
$mhs2->setID(2);
$mhs2->setNama("Andi");
$mhs2->setJurusan("Desain Komunikasi Visual");
$mhs2->setNIM("7654321");
$mhs2->setEmail("andi@ciputra.ac.id");
$mhs2->setFoto("andi.jpg");
$mhs2->setIpk(3.7);
$mhs2->setJenisBeasiswa("Silver");

// Mengubah data kelas
$kelas1 = new Kelas("508", $mhs1);
$kelas2 = new Kelas("509", $mhs2);

// Menampilkan kelas
$kelas1->tampilkanKelas();
echo "<br>";
$kelas2->tampilkanKelas();
?>
