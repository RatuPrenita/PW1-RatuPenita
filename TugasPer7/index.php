<?php
include "DataHewan.php";
class Kucing extends hewan{   
    public function getSuara(){
        return "Meow";
    }
    public function info(){
        echo "Jenis Hewan : kucing<br>";
        echo "Nama : ".$this->getNama()."<br>";
        echo "Umur : ".$this->getUmur()."<br>";
        echo "Suara : ".$this->getSuara()."<br>";
    }
}

class Anjing extends hewan{
    public function getSuara(){
        return "gok gok";
    }
    public function info(){
    echo "Jenis hewan : Anjing<br>";
    echo "Nama : ".$this->getNama()."<br>";
    echo "Umur : ".$this->getUmur()."<br>";
    echo "Suara : ".$this->getSuara()."<br>";   
    }
}
$kucing = new Kucing("Xixi",1);
$anjing = new Anjing("cruella", 2);
$kucing->info();
echo"<br>";
$anjing->info();