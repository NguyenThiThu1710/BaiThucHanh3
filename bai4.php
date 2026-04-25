<?php
class Sach {
    public $tenSach;
    public $tacGia;
    public $namXuatBan;

    public function capNhatNamXB($nam) {
        $this->namXuatBan = $nam;
    }

       public function hienThiThongTin() {
        return "Ten sach: " . $this->tenSach . 
               " - Tac gia: " . $this->tacGia . 
               " - Nam XB: " . $this->namXuatBan;
    }
}

$sach = new Sach();
$sach->tenSach = "Lap trinh PHP";
$sach->tacGia = "Nguyen Van A";
$sach->namXuatBan = 2020;

echo "Truoc khi cap nhat:<br>";
echo $sach->hienThiThongTin() . "<br><br>";

$sach->capNhatNamXB(2024);

echo "Sau khi cap nhat:<br>";
echo $sach->hienThiThongTin();
?>