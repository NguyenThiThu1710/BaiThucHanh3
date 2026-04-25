<?php
class Sach {
    public $tenSach;
    public $tacGia;
    public $namXuatBan;

    public function hienThiThongTin() {
        return "Ten sach: " . $this->tenSach . 
               " - Tac gia: " . $this->tacGia . 
               " - Nam XB: " . $this->namXuatBan;
    }
}

$sach1 = new Sach();
$sach1->tenSach = "Lap trinh PHP";
$sach1->tacGia = "Nguyen Van A";
$sach1->namXuatBan = 2020;

$sach2 = new Sach();
$sach2->tenSach = "Co so du lieu";
$sach2->tacGia = "Tran Thi B";
$sach2->namXuatBan = 2021;

echo $sach1->hienThiThongTin() . "<br>";
echo $sach2->hienThiThongTin();
?>