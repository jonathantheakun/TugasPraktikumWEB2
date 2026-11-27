<?php
require_once 'Animal.php';

class Anjing extends Hewan {
    public function getJenis() {
        return "Anjing";
    }

    public function getSuara() {
        return "Guk... Guk...";
    }
}
?>