<?php
class Hewan {
    private $nama, $umur;

    function __construct() {
        echo "Ciri-ciri Hewan<br><br>";
    }

    function SetNama($nama) {
        $this->nama = $nama;
    }
    function SetUmur($umur) {
        $this->umur = $umur;
    }

    function GetNama() {
        return $this->nama;
    }
    function GetUmur() {
        return $this->umur;
    }
}

class Kucing extends Hewan {
    function GetSuara() {
        echo "Meong! Meong!";
    }
    
    function GetJenis() {
        return "Kucing";
    }
}

class Anjing extends Hewan {
    function GetSuara() {
        echo "Guk! Guk! Guk!";
    }

    function GetJenis() {
        return "Anjing";
    }
}
$kucing = new Kucing();
$kucing->SetNama("Deas");
$kucing->SetUmur("3");

echo "Nama Hewan : " . $kucing->GetNama() . "<br>";
echo "Umur : " . $kucing->GetUmur() . " tahun<br>";
echo "Jenis : " . $kucing->GetJenis() . "<br>";
echo "Suara : ";
$kucing->GetSuara();
echo "<br><br>";

$anjing = new Anjing();
$anjing->SetNama("Denis");
$anjing->SetUmur("5");

echo "Nama Hewan : " . $anjing->GetNama() . "<br>";
echo "Umur : " . $anjing->GetUmur() . " tahun<br>";
echo "Jenis : " . $anjing->GetJenis() . "<br>";
echo "Suara : ";
$anjing->GetSuara();
echo "<br>";
?>