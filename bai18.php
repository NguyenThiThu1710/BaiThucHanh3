<?php
interface ChupAnh {
    public function takePhoto();
}

interface Internet {
    public function browseWeb();
}

class SmartPhone implements ChupAnh, Internet {
    public function takePhoto() {
        echo "Dang chup anh<br>";
    }

    public function browseWeb() {
        echo "Dang truy cap internet<br>";
    }
}

$phone = new SmartPhone();
$phone->takePhoto();
$phone->browseWeb();
?>