<?php
include_once "Hewan.php";

class Kucing extends Hewan{
    public function getSuara(){
        return "Hayang Baso di Sanguan";
    }
    public function getJenis(){
        return "Kucing";
    }
}