<?php
class HinhTron {
    const PI = 3.14;

    public function tinhDienTich($banKinh) {
        return self::PI * $banKinh * $banKinh;
    }
}

echo "Gia tri PI: " . HinhTron::PI . "<br>";

$ht = new HinhTron();
echo "Dien tich: " . $ht->tinhDienTich(5);
?>