<?php
class Sach {
    public $tenSach;
    public $tacGia;
    public $namXuatBan;
}

$sach1 = new Sach();
$sach1->tenSach = "Lap trinh PHP";
$sach1->tacGia = "Nguyen Van A";
$sach1->namXuatBan = 2020;

$sach2 = new Sach();
$sach2->tenSach = "Co so du lieu";
$sach2->tacGia = "Tran Thi B";
$sach2->namXuatBan = 2021;

echo "SACH 1:<br>";
echo "Ten sach: " . $sach1->tenSach . "<br>";
echo "Tac gia: " . $sach1->tacGia . "<br>";
echo "Nam XB: " . $sach1->namXuatBan . "<br><br>";

echo "SACH 2:<br>";
echo "Ten sach: " . $sach2->tenSach . "<br>";
echo "Tac gia: " . $sach2->tacGia . "<br>";
echo "Nam XB: " . $sach2->namXuatBan;
?>