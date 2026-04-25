<?php
class TaiKhoan {
    private $matKhau;

    public function setMatKhau($newPass) {
        if (strlen($newPass) < 6) {
            echo "Mat khau phai co it nhat 6 ky tu<br>";
        } else {
            $this->matKhau = $newPass;
            echo "Dat mat khau thanh cong<br>";
        }
    }
}

$tk = new TaiKhoan();

$tk->setMatKhau("123");
$tk->setMatKhau("123456");
?>

