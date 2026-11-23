<?php
include_once "Kucing.php";
include_once "Anjing.php";

$kucing = new Kucing();
$kucing->setNama("OPET");
$kucing->setUmur("82 bulan");

$anjing = new Anjing();
$anjing->setNama("Muso");
$anjing->setUmur("24 bulan");

echo "<h3>DATA HEWAN 1</h3>";
echo "Jenis : ".$kucing->getJenis().
"<br>";
echo "Nama  : ".$kucing->getNama().
"<br>";
echo "Umur  : ".$kucing->getUmur().
"<br>";
echo "Suara : ".$kucing->getSuara().
"<br>";

echo "<h3>DATA HEWAN 2</h3>";
echo "Jenis : ".$anjing->getJenis().
"<br>";
echo "Nama  : ".$anjing->getNama().
"<br>";
echo "Umur  : ".$anjing->getUmur().
"<br>";
echo "Suara : ".$anjing->getSuara().
"<br>";