<?php
class DongVat {
    public function phatAmThanh() {
        echo "Dong vat dang phat am thanh<br>";
    }
}

class ConCho extends DongVat {
    public function phatAmThanh() {
        echo "Cho keu: Gau gau<br>";
    }
}

class ConMeo extends DongVat {
    public function phatAmThanh() {
        echo "Meo keu: Meo meo<br>";
    }
}

$cho = new ConCho();
$meo = new ConMeo();

$cho->phatAmThanh();
$meo->phatAmThanh();
?>