<?php
class NguoiDung {
    public $tenDangNhap;
    public $email;

    public function __construct($user, $mail) {
        $this->tenDangNhap = $user;
        $this->email = $mail;

        echo "Tao doi tuong thanh cong cho user: " . $this->tenDangNhap . "<br>";
    }
}

$user1 = new NguoiDung("admin", "admin@gmail.com");
$user2 = new NguoiDung("thu", "thu@gmail.com");

echo "<br>Thong tin user 1:<br>";
echo "Ten dang nhap: " . $user1->tenDangNhap . "<br>";
echo "Email: " . $user1->email . "<br>";

echo "<br>Thong tin user 2:<br>";
echo "Ten dang nhap: " . $user2->tenDangNhap . "<br>";
echo "Email: " . $user2->email;
?>