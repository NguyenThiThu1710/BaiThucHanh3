<?php
abstract class HinhHoc {
    abstract public function tinhDienTich();
}

class HinhVuong extends HinhHoc {
    private $canh;

    public function __construct($canh) {
        $this->canh = $canh;
    }

    public function tinhDienTich() {
        return $this->canh * $this->canh;
    }
}

class HinhChuNhat extends HinhHoc {
    private $dai;
    private $rong;

    public function __construct($dai, $rong) {
        $this->dai = $dai;
        $this->rong = $rong;
    }

    public function tinhDienTich() {
        return $this->dai * $this->rong;
    }
}

$hv = new HinhVuong(5);
$hcn = new HinhChuNhat(4, 6);

echo "Dien tich hinh vuong: " . $hv->tinhDienTich() . "<br>";
echo "Dien tich hinh chu nhat: " . $hcn->tinhDienTich();
?>