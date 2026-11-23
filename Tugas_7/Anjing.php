<?php
include_once "Hewan.php";

class Anjing extends Hewan{
    public function getSuara(){
        return "Minjem hela cepe ke di gantian!!!";
    }
    public function getJenis(){
        return "anjing";
    }
}