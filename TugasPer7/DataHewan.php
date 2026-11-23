<?php
class hewan{
    private $Nama;
    private $Umur;

    public function __construct($Nama, $Umur){
        $this->nama = $Nama;
        $this->umur = $Umur;
    }

    public function setNama($Nama){
        $this->nama = $Nama;
    }

     public function setUmur($Umur){
        $this->umur = $Umur;
    }

     public function getNama(){
        return $this->nama;
    }

     public function getUmur(){
        return $this->umur;
    }
}