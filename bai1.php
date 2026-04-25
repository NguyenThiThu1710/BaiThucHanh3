<?php
class Sach {
    public $tenSach;
    public $tacGia;
    public $namXuatBan;
}

$sach = new Sach();
$sach->tenSach = "Bai Thuc Hanh 3: Lap trinh PHP";
$sach->tacGia = "Nguyen Thi Thu";
$sach->namXuatBan = 2026;

echo "Ten sach: " . $sach->tenSach . "<br>";
echo "Tac gia: " . $sach->tacGia . "<br>";
echo "Nam XB: " . $sach->namXuatBan;
?>
