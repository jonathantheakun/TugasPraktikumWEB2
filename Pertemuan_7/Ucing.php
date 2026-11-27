<?php
require_once 'Animal.php';

class Kucing extends Hewan {
    public function getJenis() {
        return "Kucing";
    }

    public function getSuara() {
        return "Meong... Meong...";
    }
}
?>