<?php
interface ThanhToan {
    public function pay($amount);
}

class ChuyenKhoan implements ThanhToan {
    public function pay($amount) {
        echo "Da thanh toan " . $amount . " qua Ngan hang<br>";
    }
}

class TheTinDung implements ThanhToan {
    public function pay($amount) {
        echo "Da thanh toan " . $amount . " bang the tin dung<br>";
    }
}

$ck = new ChuyenKhoan();
$ttd = new TheTinDung();

$ck->pay(1000000);
$ttd->pay(2000000);
?>