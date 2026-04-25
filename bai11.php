<?php
class TienTe {
    public static function formatVND($soTien) {
        return number_format($soTien, 0, ',', '.') . " VND";
    }
}

echo TienTe::formatVND(1000000) . "<br>";
echo TienTe::formatVND(25000000);
?>