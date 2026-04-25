<?php
class DongVat {
    protected $canNang;
}

class ConCho extends DongVat {
    public function setCanNang($kg) {
        $this->canNang = $kg;
    }

    public function hienThiCanNang() {
        echo "Can nang: " . $this->canNang . " kg";
    }
}

$cho = new ConCho();
$cho->setCanNang(10);
$cho->hienThiCanNang();

?>