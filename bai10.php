<?php
class SinhVien {
    public static $count = 0;

    public function __construct() {
        self::$count++;
    }
}

$sv1 = new SinhVien();
$sv2 = new SinhVien();
$sv3 = new SinhVien();

echo "Tong sinh vien: " . SinhVien::$count;
?>