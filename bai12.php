<?php
class DongVat {
    public $ten;
}

class ConCho extends DongVat {
    public function keu() {
        echo $this->ten . " dang sua...";
    }
}

$milu = new ConCho();
$milu->ten = "Milu";
$milu->keu();
?>