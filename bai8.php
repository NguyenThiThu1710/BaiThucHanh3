<?php
class SanPham {
    private $tenSP;
    private $giaSP;

    public function setTenSP($ten) {
        $this->tenSP = $ten;
    }

    public function getTenSP() {
        return $this->tenSP;
    }

    public function setGiaSP($gia) {
        $this->giaSP = $gia;
    }

    public function getGiaSP() {
        return $this->giaSP;
    }
}

$sp = new SanPham();

$sp->setTenSP("Dien thoai");
$sp->setGiaSP(5000000);

echo "Ten san pham: " . $sp->getTenSP() . "<br>";
echo "Gia san pham: " . $sp->getGiaSP();
?>