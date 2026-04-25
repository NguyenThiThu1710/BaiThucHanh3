<?php
class NguoiDung {
    public $tenDangNhap;
    public $email;

    public function __construct($user, $mail) {
        $this->tenDangNhap = $user;
        $this->email = $mail;
        echo "Tao doi tuong: " . $this->tenDangNhap . "<br>";
    }

    public function __destruct() {
        echo "Doi tuong " . $this->tenDangNhap . " da bi huy<br>";
    }
}

$user1 = new NguoiDung("admin", "admin@gmail.com");
$user2 = new NguoiDung("thu", "thu@gmail.com");

echo "Dang chay chuong trinh...<br>";
?>